<?php
/*
 * e04-BD_problema_solucion.php
 *  (FICHERO CON LAS SOLUCIONES)
 *  Problemas de: escribir datos (INSERT, UPDATE, DELETE, rowCount, errores de integridad, validación)
 *  (repasa los ejemplos de ../e04-BD.php)
 *
 *  Resuelve cada problema donde se indica y ejecútalo en modo depuración para comprobarlo.
 *  Necesita la base de datos "proyecto" y MariaDB arrancado. Todo se hace dentro de una transacción que
 *  se deshace al final: la base de datos queda como estaba.
 */
require_once __DIR__ . '/../utilidades.php';

$pdo = conexionEjemplos();
$pdo->beginTransaction();

// =============================================================================================
// PROBLEMA 1. Alta de una familia con mensajes claros
//  Escribe altaFamilia(PDO $pdo, string $codigo, string $nombre): string que guarde la familia (el código
//  en mayúsculas y sin espacios alrededor) y devuelva "Familia ALTAV creada", "Ya existe una familia con
//  el código CONSOL" o "El código es demasiado largo (máximo 6 caracteres)" según lo que diga la base de
//  datos. Los demás errores no se capturan.
// =============================================================================================
titulo('Problema 1');
// completa aquí tu solución
// ---- SOLUCIÓN ----
function altaFamilia(PDO $pdo, string $codigo, string $nombre): string
{
    $codigo = strtoupper(trim($codigo));
    try {
        $pdo->prepare('INSERT INTO familias (cod, nombre) VALUES (?, ?)')->execute([$codigo, $nombre]);
        return "Familia $codigo creada";
    } catch (PDOException $e) {
        return match ($e->errorInfo[1] ?? null) {
            1062 => "Ya existe una familia con el código $codigo",
            1406 => 'El código es demasiado largo (máximo 6 caracteres)',
            default => throw $e,
        };
    }
}

ver('nueva', altaFamilia($pdo, ' altav ', 'Altavoces'));                   // "Familia ALTAV creada"
ver('repetida', altaFamilia($pdo, 'consol', 'Consolas otra vez'));         // "Ya existe una familia con el código CONSOL"
ver('larga', altaFamilia($pdo, 'ALTAVOCES', 'Altavoces'));                 // "El código es demasiado largo (máximo 6 caracteres)"

// =============================================================================================
// PROBLEMA 2. Cambiar un precio y saber qué ha pasado
//  Escribe cambiarPrecio(PDO $pdo, int $id, string $precio): string que devuelva "Precio cambiado",
//  "El precio era el mismo" o "El producto no existe". Recuerda que rowCount() da 0 en los dos últimos
//  casos: averigua cuál de ellos es SIN abrir otra conexión.
// =============================================================================================
titulo('Problema 2');
// completa aquí tu solución
// ---- SOLUCIÓN ----
function cambiarPrecio(PDO $pdo, int $id, string $precio): string
{
    $cambio = $pdo->prepare('UPDATE productos SET pvp = ? WHERE id = ?');
    $cambio->execute([$precio, $id]);
    if ($cambio->rowCount() === 1) {
        return 'Precio cambiado';
    }
    $existe = $pdo->prepare('SELECT COUNT(*) FROM productos WHERE id = ?');
    $existe->execute([$id]);
    return $existe->fetchColumn() > 0 ? 'El precio era el mismo' : 'El producto no existe';
}

ver('a 265 €', cambiarPrecio($pdo, 1, '265.00'));                          // "Precio cambiado"
ver('otra vez a 265 €', cambiarPrecio($pdo, 1, '265.00'));                 // "El precio era el mismo"
ver('producto 999', cambiarPrecio($pdo, 999, '10.00'));                    // "El producto no existe"

// =============================================================================================
// PROBLEMA 3. Recibir un pedido del proveedor
//  Escribe recibirPedido(PDO $pdo, int $tienda, array $lineas): array que sume a la tienda las unidades de
//  cada línea [producto => unidades] (creando la fila de stock si no existe) con una única sentencia
//  preparada, y devuelva cuántas filas se han creado y cuántas se han actualizado:
//  ['nuevas' => ..., 'actualizadas' => ...]. Pista: el rowCount de ON DUPLICATE KEY UPDATE.
// =============================================================================================
titulo('Problema 3');
$pedido = [1 => 3, 4 => 2, 15 => 1];                    // el 1 no está en SUCURSAL2; el 4 y el 15, sí
// completa aquí tu solución
// ---- SOLUCIÓN ----
function recibirPedido(PDO $pdo, int $tienda, array $lineas): array
{
    $sumar = $pdo->prepare('INSERT INTO stocks (producto, tienda, unidades) VALUES (?, ?, ?) '
        . 'ON DUPLICATE KEY UPDATE unidades = unidades + VALUES(unidades)');
    $cuenta = ['nuevas' => 0, 'actualizadas' => 0];
    foreach ($lineas as $producto => $unidades) {
        $sumar->execute([$producto, $tienda, $unidades]);
        match ($sumar->rowCount()) {
            1 => $cuenta['nuevas']++,
            2 => $cuenta['actualizadas']++,
            default => null,
        };
    }
    return $cuenta;
}

ver('pedido a SUCURSAL2', recibirPedido($pdo, 3, $pedido));                // ['nuevas' => 1, 'actualizadas' => 2]
ver('unidades del 4 en SUCURSAL2', $pdo->query('SELECT unidades FROM stocks WHERE producto = 4 AND tienda = 3')->fetchColumn()); // 3

// =============================================================================================
// PROBLEMA 4. Validar el formulario de stock
//  El formulario para fijar las unidades de un producto en una tienda envía producto, tienda y unidades
//  (todo texto). Escribe erroresStock(array $datos, array $tiendas): array que devuelva [campo => mensaje]:
//  producto y tienda deben ser enteros mayores que 0 y la tienda una de $tiendas (sus id); unidades, un
//  entero entre 0 y 10000. Sin errores, [].
// =============================================================================================
titulo('Problema 4');
$tiendas = $pdo->query('SELECT id FROM tiendas')->fetchAll(PDO::FETCH_COLUMN);
$envios = [
    'correcto' => ['producto' => '4', 'tienda' => '2', 'unidades' => '7'],
    'mal' => ['producto' => '4abc', 'tienda' => '9', 'unidades' => '-1'],
    'vacío' => [],
];
// completa aquí tu solución
// ---- SOLUCIÓN ----
function erroresStock(array $datos, array $tiendas): array
{
    $errores = [];
    $producto = filter_var($datos['producto'] ?? '', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    $tienda = filter_var($datos['tienda'] ?? '', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    $unidades = filter_var($datos['unidades'] ?? '', FILTER_VALIDATE_INT, ['options' => ['min_range' => 0, 'max_range' => 10000]]);
    if ($producto === false) {
        $errores['producto'] = 'Producto no válido';
    }
    if ($tienda === false || !in_array($tienda, $tiendas, true)) {
        $errores['tienda'] = 'Elige una tienda de la lista';
    }
    if ($unidades === false) {
        $errores['unidades'] = 'Las unidades deben ser un número entre 0 y 10000';
    }
    return $errores;
}

ver('correcto', erroresStock($envios['correcto'], $tiendas));              // []
ver('mal', erroresStock($envios['mal'], $tiendas));                        // ['producto' => 'Producto no válido', 'tienda' => 'Elige una tienda de la lista', 'unidades' => 'Las unidades deben ser un número entre 0 y 10000']
ver('vacío', erroresStock($envios['vacío'], $tiendas));                    // ['producto' => 'Producto no válido', 'tienda' => 'Elige una tienda de la lista', 'unidades' => 'Las unidades deben ser un número entre 0 y 10000']

// =============================================================================================
// PROBLEMA 5. Borrar una familia sin llevarse sus productos
//  La tabla productos tiene ON DELETE CASCADE hacia familias: ¡borrar una familia borra sus productos (y su
//  stock)! Escribe borrarFamilia(PDO $pdo, string $codigo): string que solo la borre si no tiene
//  productos y devuelva "Familia VACIA borrada", "No se puede borrar CONSOL: tiene 2 productos" o
//  "No existe la familia XYZ".
// =============================================================================================
titulo('Problema 5');
$pdo->exec("INSERT INTO familias (cod, nombre) VALUES ('VACIA', 'Familia sin productos')");
// completa aquí tu solución
// ---- SOLUCIÓN ----
function borrarFamilia(PDO $pdo, string $codigo): string
{
    $productos = $pdo->prepare('SELECT COUNT(*) FROM productos WHERE familia = ?');
    $productos->execute([$codigo]);
    $cuantos = (int) $productos->fetchColumn();
    if ($cuantos > 0) {
        return "No se puede borrar $codigo: tiene $cuantos productos";
    }
    $baja = $pdo->prepare('DELETE FROM familias WHERE cod = ?');
    $baja->execute([$codigo]);
    return $baja->rowCount() === 1 ? "Familia $codigo borrada" : "No existe la familia $codigo";
}

ver('VACIA', borrarFamilia($pdo, 'VACIA'));                                // "Familia VACIA borrada"
ver('CONSOL', borrarFamilia($pdo, 'CONSOL'));                              // "No se puede borrar CONSOL: tiene 2 productos"
ver('XYZ', borrarFamilia($pdo, 'XYZ'));                                    // "No existe la familia XYZ"

$pdo->rollBack();                                       // la base de datos queda como estaba
ver('familias al terminar', $pdo->query('SELECT COUNT(*) FROM familias')->fetchColumn()); // 15
