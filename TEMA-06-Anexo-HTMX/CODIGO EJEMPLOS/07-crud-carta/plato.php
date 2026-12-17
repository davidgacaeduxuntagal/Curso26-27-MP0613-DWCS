<?php
/*
 * 07-crud-carta/plato.php
 * Atiende todas las peticiones de la carta; el MÉTODO HTTP dice qué se hace:
 *   GET    plato.php?id=N                la fila normal (botón Cancelar)
 *   GET    plato.php?id=N&modo=editar    la fila en edición (botón Editar)
 *   POST   plato.php                     alta (formulario de index.php)
 *   PUT    plato.php?id=N                guardar los cambios (botón Guardar); los datos, en el cuerpo
 *   DELETE plato.php?id=N                borrar (botón Borrar)
 * Las que cambian datos (POST, PUT, DELETE) exigen el token CSRF.
 *
 * Todo lo que llega viene del cliente: el id se valida (?id=abc, ?id[]=1, ids que no existen → 400 / 404),
 * los campos se validan con validarPlato() y todo se escribe escapado.
 * Los errores de la base de datos van al error_log; al usuario, un mensaje sin detalles técnicos.
 */
declare(strict_types=1);

require __DIR__ . '/funciones.php';

iniciarSesion();

$metodo = $_SERVER['REQUEST_METHOD'];
if (!in_array($metodo, ['GET', 'POST', 'PUT', 'DELETE'], true)) {
    http_response_code(405);
    header('Allow: GET, POST, PUT, DELETE');
    exit('Método no permitido.');
}
if ($metodo !== 'GET' && !csrfValido()) {
    http_response_code(403);
    exit('Falta el token CSRF o no es válido. Recarga la página.');
}

try {
    match ($metodo) {
        'GET' => verFila(),
        'POST' => alta(),
        'PUT' => guardar(),
        'DELETE' => borrar(),
    };
} catch (PDOException $ex) {
    error_log('plato.php: ' . $ex->getMessage());
    http_response_code(500);
    echo 'Error en la base de datos.';
}

/** El id de la URL, o termina con 400 (no es un número válido) o 404 (no existe ese plato). */
function platoDeLaUrl(): array
{
    $id = idDeLaUrl();
    if ($id === null) {
        http_response_code(400);
        exit('Identificador no válido.');
    }
    $plato = plato($id);
    if ($plato === null) {
        http_response_code(404);
        exit('No existe ese plato.');
    }
    return $plato;
}

function verFila(): void
{
    $plato = platoDeLaUrl();
    if (($_GET['modo'] ?? '') === 'editar') {
        $valores = [
            'nombre' => $plato['nombre'],
            'categoria' => $plato['categoria'],
            'precio' => number_format($plato['precio'] / 100, 2, ',', ''),
        ];
        echo pintarFilaEdicion((int) $plato['id'], $valores);
    } else {
        echo pintarFila($plato);
    }
}

/**
 * Alta. Con htmx, el formulario tiene hx-target="#filas" y hx-swap="beforeend":
 *  - bien (200): la fila nueva (se añade al final de la tabla) + el contador y el bloque de errores (vacío),
 *    fuera de banda;
 *  - errores (422): el servidor CAMBIA EL DESTINO con las cabeceras HX-Retarget y HX-Reswap, para que la lista de
 *    errores no se añada a la tabla sino que sustituya el contenido de #errores-alta.
 * Sin JavaScript: PRG (los errores y lo escrito pasan por la sesión a index.php).
 */
function alta(): void
{
    [$valores, $plato, $errores] = validarPlato($_POST);
    if ($plato !== null) {
        try {
            $plato = insertarPlato($plato);
        } catch (PDOException $ex) {
            if (!esDuplicado($ex)) {
                throw $ex;
            }
            $errores['nombre'] = 'Ya hay un plato con ese nombre.';
        }
    }

    if (!esPeticionHtmx()) {
        $_SESSION['alta'] = $errores === [] ? ['ok' => 'Plato añadido: ' . $valores['nombre']]
            : ['valores' => $valores, 'errores' => $errores];
        header('Location: index.php', true, 303);
        return;
    }
    if ($errores !== []) {
        http_response_code(422);
        header('HX-Retarget: #errores-alta');
        header('HX-Reswap: innerHTML');
        echo '<ul class="aviso-error">';
        foreach ($errores as $mensaje) {
            echo '<li>', e($mensaje), '</li>';
        }
        echo '</ul>';
        return;
    }
    echo pintarFila($plato, true), "\n";
    echo pintarContador(contarPlatos(), true), "\n";
    echo '<div id="errores-alta" hx-swap-oob="true"></div>';
}

/** PUT: los datos llegan en el cuerpo de la petición; PHP no rellena $_POST con PUT. */
function guardar(): void
{
    $actual = platoDeLaUrl();
    $id = (int) $actual['id'];
    parse_str((string) file_get_contents('php://input'), $datos);   // en PHP 8.4: [$datos] = request_parse_body();
    [$valores, $plato, $errores] = validarPlato($datos);
    if ($plato !== null) {
        try {
            actualizarPlato($id, $plato);
            echo pintarFila(['id' => $id] + $plato);       // 200: la fila normal, ya guardada
            return;
        } catch (PDOException $ex) {
            if (!esDuplicado($ex)) {
                throw $ex;
            }
            $errores['nombre'] = 'Ya hay otro plato con ese nombre.';
        }
    }
    http_response_code(422);                              // la fila de edición otra vez, con lo escrito y los errores
    echo pintarFilaEdicion($id, $valores, $errores);
}

/** DELETE: respuesta vacía (la fila desaparece con outerHTML) + el contador fuera de banda. */
function borrar(): void
{
    $id = idDeLaUrl();
    if ($id === null) {
        http_response_code(400);
        exit('Identificador no válido.');
    }
    if (!borrarPlato($id)) {
        http_response_code(404);
        exit('No existe ese plato.');
    }
    echo pintarContador(contarPlatos(), true);
}
