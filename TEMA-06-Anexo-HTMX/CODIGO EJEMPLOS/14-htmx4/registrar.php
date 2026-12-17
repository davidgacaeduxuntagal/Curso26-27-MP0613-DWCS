<?php
/*
 * 14-htmx4/registrar.php
 * POST usuario, email (+ token CSRF): 422 con el formulario y los errores, o 200 con el mensaje de éxito.
 * Con htmx (petición parcial) solo el trozo; sin JavaScript, la página completa.
 */
declare(strict_types=1);

require __DIR__ . '/funciones.php';
require __DIR__ . '/vistas-formulario.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
    exit('Método no permitido.');
}
comprobarCsrf();

$usuario = is_string($_POST['usuario'] ?? null) ? trim($_POST['usuario']) : '';
$email = is_string($_POST['email'] ?? null) ? trim($_POST['email']) : '';
$errores = validarRegistro($usuario, $email);

if ($errores !== []) {
    http_response_code(422);
    $html = vistaFormulario($usuario, $email, $errores);
} else {
    $html = '<div id="registro" class="mensaje-ok">Usuario <strong>' . e($usuario) . '</strong> registrado.</div>';
}
if (esPeticionParcial()) {
    echo $html;
} else {
    echo vistaInicioPagina('Formulario con error 422 (htmx 4)'), $html, "\n</body>\n</html>\n";
}
