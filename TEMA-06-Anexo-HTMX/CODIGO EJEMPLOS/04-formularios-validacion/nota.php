<?php
/*
 * 04-formularios-validacion/nota.php
 * Recibe las peticiones PUT, PATCH y DELETE de metodos.php sobre la "nota del día" (guardada en la sesión).
 *
 * Lo importante: PHP solo rellena $_POST con las peticiones POST. Con PUT y PATCH, htmx envía los datos en el
 * cuerpo (application/x-www-form-urlencoded, igual que un POST), pero $_POST llega VACÍO: hay que leer el
 * cuerpo con file_get_contents('php://input') y descomponerlo con parse_str().
 *   PHP 8.4 añade request_parse_body(), que hace eso mismo (y también entiende multipart/form-data):
 *       [$datos, $ficheros] = request_parse_body();
 * Con DELETE, htmx 2 pone los parámetros en la URL (htmx.config.methodsThatUseUrlParams = ['get', 'delete']):
 * se leen en $_GET.
 *
 * Todas cambian datos, así que exigen el token CSRF (cabecera X-CSRF-Token, de hx-headers en el <body>).
 */
declare(strict_types=1);

require __DIR__ . '/funciones.php';
require __DIR__ . '/parciales/nota.php';

iniciarSesion();

$metodo = $_SERVER['REQUEST_METHOD'];
if (!in_array($metodo, ['PUT', 'PATCH', 'DELETE'], true)) {
    http_response_code(405);
    header('Allow: PUT, PATCH, DELETE');
    exit('Método no permitido.');
}
if (!csrfValido()) {
    http_response_code(403);
    exit('Falta el token CSRF o no es válido.');
}

$cuerpo = (string) file_get_contents('php://input');
$datos = [];
if ($metodo === 'PUT' || $metodo === 'PATCH') {
    parse_str($cuerpo, $datos);
}
$nota = array_key_exists('nota', $_SESSION) ? $_SESSION['nota'] : NOTA_INICIAL;

if ($metodo === 'PUT') {                         // PUT: sustituye la nota entera
    $texto = is_string($datos['texto'] ?? null) ? trim($datos['texto']) : '';
    if ($texto === '' || mb_strlen($texto) > 100) {
        http_response_code(422);
        echo pintarNota($nota), '<p class="aviso-error">La nota debe tener entre 1 y 100 caracteres.</p>',
            pintarRecibido($metodo, $cuerpo, $datos);
        exit;
    }
    $nota = ['texto' => $texto, 'importante' => false];
} elseif ($metodo === 'PATCH') {                 // PATCH: cambia solo una parte (si hay nota)
    $importante = $datos['importante'] ?? null;
    if ($nota === null || !in_array($importante, ['0', '1'], true)) {
        http_response_code(422);
        echo pintarNota($nota), '<p class="aviso-error">No hay nota que cambiar o el dato no es válido.</p>',
            pintarRecibido($metodo, $cuerpo, $datos);
        exit;
    }
    $nota['importante'] = $importante === '1';
} else {                                         // DELETE: la borra
    $nota = null;
}
$_SESSION['nota'] = $nota;

echo pintarNota($nota), "\n", pintarRecibido($metodo, $cuerpo, $datos);
