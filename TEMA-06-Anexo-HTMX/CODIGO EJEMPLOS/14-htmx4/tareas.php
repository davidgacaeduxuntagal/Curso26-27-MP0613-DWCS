<?php
/*
 * 14-htmx4/tareas.php
 *   GET                    la lista (contenido de #lista)
 *   POST texto=...         añade una tarea y devuelve la lista (422 + la lista si el texto no es válido:
 *                          en htmx 4 también se intercambia)
 *   DELETE ?id=N | ?todas=1  borra una tarea o todas y devuelve la lista
 * Los cambios (POST, DELETE) exigen el token CSRF (cabecera X-CSRF-Token, de hx-headers:inherited del <body>).
 */
declare(strict_types=1);

require __DIR__ . '/funciones.php';
require __DIR__ . '/vistas-lista.php';

$metodo = $_SERVER['REQUEST_METHOD'];
if (!in_array($metodo, ['GET', 'POST', 'DELETE'], true)) {
    http_response_code(405);
    header('Allow: GET, POST, DELETE');
    exit('Método no permitido.');
}
if ($metodo !== 'GET') {
    comprobarCsrf();
}

$tareas = tareas();
if ($metodo === 'POST') {
    $texto = is_string($_POST['texto'] ?? null) ? trim($_POST['texto']) : '';
    if ($texto === '' || mb_strlen($texto) > 100) {
        http_response_code(422);
        echo '<li class="error">La tarea debe tener entre 1 y 100 caracteres.</li>';
    } else {
        $tareas[($tareas === [] ? 0 : max(array_keys($tareas))) + 1] = $texto;
    }
} elseif ($metodo === 'DELETE') {
    if (($_GET['todas'] ?? '') === '1') {
        $tareas = [];
    } else {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        if (is_int($id)) {
            unset($tareas[$id]);
        }
    }
}
$_SESSION['tareas'] = $tareas;
echo vistaTareas();
