<?php
/*
 * 05-fetch-json-tienda/productos.php
 * Un script PHP que no devuelve una página, sino DATOS en JSON: los productos de una familia de la tienda.
 * Lo llama index.php con fetch, pero se puede abrir en el navegador para ver la respuesta:
 *     http://localhost:8000/05-fetch-json-tienda/productos.php?familia=CONSOL
 *
 * Respuesta (siempre con la misma estructura y con el código HTTP adecuado):
 *     200  {"ok": true, "familia": {"cod": "CONSOL", "nombre": "Consolas"}, "productos": [{"id": 1, ...}, ...]}
 *     400  {"ok": false, "error": "Código de familia no válido"}     (falta el parámetro o tiene otro formato)
 *     404  {"ok": false, "error": "No existe la familia XYZ"}
 *     500  {"ok": false, "error": "Error en la base de datos"}       (el detalle técnico va al log, no al usuario)
 */
declare(strict_types=1);

require __DIR__ . '/conexion.php';

/** Envía la respuesta JSON con su código HTTP y termina. */
function responder(int $codigo, array $datos): never
{
    http_response_code($codigo);
    echo json_encode($datos, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
    exit;
}

// 1. La cabecera, antes de escribir nada: el navegador sabrá que recibe JSON en UTF-8
header('Content-Type: application/json; charset=utf-8');

// 2. Validar el parámetro: los códigos de familia son de 1 a 6 letras mayúsculas o números (CONSOL, MP3...)
$familia = is_string($_GET['familia'] ?? null) ? $_GET['familia'] : '';
if (preg_match('/^[A-Z0-9]{1,6}$/', $familia) !== 1) {
    responder(400, ['ok' => false, 'error' => 'Código de familia no válido']);
}

// 3. Consultas preparadas: el código de familia nunca se pega dentro del SQL
try {
    $stmt = conectar()->prepare('SELECT cod, nombre FROM familias WHERE cod = :cod');
    $stmt->execute([':cod' => $familia]);
    $datosFamilia = $stmt->fetch();
    if ($datosFamilia === false) {
        responder(404, ['ok' => false, 'error' => "No existe la familia $familia"]);
    }

    $stmt = conectar()->prepare('SELECT id, nombre, nombre_corto, pvp FROM productos WHERE familia = :cod ORDER BY nombre');
    $stmt->execute([':cod' => $familia]);
    $productos = [];
    foreach ($stmt as $fila) {
        // PDO devuelve los números de MySQL como strings: los convertimos para que en JSON sean números
        $productos[] = [
            'id' => (int) $fila['id'],
            'nombre' => $fila['nombre'],
            'nombre_corto' => $fila['nombre_corto'],
            'pvp' => (float) $fila['pvp'],
        ];
    }
} catch (PDOException $ex) {
    error_log('productos.php: ' . $ex->getMessage());
    responder(500, ['ok' => false, 'error' => 'Error en la base de datos']);
}

responder(200, ['ok' => true, 'familia' => $datosFamilia, 'productos' => $productos]);
