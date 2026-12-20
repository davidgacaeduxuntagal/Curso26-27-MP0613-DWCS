<?php
/*
 * e2.php — Ejercicio resuelto: guardar en una cookie el instante de la última visita del usuario autenticado.
 *
 * - Autenticación HTTP con la tabla "usuarios" (funciones de ../comun/conexion-proyecto.php).
 * - Si es la primera visita: mensaje de bienvenida. Si no: fecha y hora de la visita anterior.
 * - La cookie dura una semana. Se guarda el instante como número (marca de tiempo) y se formatea al mostrarlo:
 *   así la cookie es corta, fácil de validar y sirve para cualquier idioma.
 * - Ojo: setcookie() envía una cabecera, así que va antes de cualquier salida; y el valor nuevo NO aparece en
 *   $_COOKIE hasta la petición siguiente.
 */
declare(strict_types=1);
require __DIR__ . '/../comun/conexion-proyecto.php';

// 1) Autenticación HTTP
$usuario = $_SERVER['PHP_AUTH_USER'] ?? null;
if ($usuario === null || !credencialesValidas($usuario, $_SERVER['PHP_AUTH_PW'] ?? '')) {
    pedirCredenciales();
}

// 2) Una cookie por usuario: su nombre solo puede tener letras, números y _
$nombreCookie = 'ultima_visita_' . preg_replace('/\W/', '_', $usuario);

// 3) Leer la cookie (si existe) y VALIDARLA: la ha podido cambiar el usuario
$anterior = filter_var($_COOKIE[$nombreCookie] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if ($anterior === false || $anterior === null || $anterior > time()) {
    $mensaje = 'Es la primera vez que visitas la página.';
} else {
    // IntlDateFormatter (extensión intl) sustituye a strftime(), obsoleta desde PHP 8.1
    $formato = new IntlDateFormatter('es_ES', IntlDateFormatter::FULL, IntlDateFormatter::MEDIUM, 'Europe/Madrid');
    $mensaje = 'Tu última visita fue el ' . $formato->format($anterior);
}

// 4) Crear o actualizar la cookie con el instante actual (una semana)
setcookie($nombreCookie, (string) time(), [
    'expires' => time() + 7 * 24 * 60 * 60,
    'path' => '/',
    'httponly' => true,        // JavaScript no puede leerla
    'samesite' => 'Lax',       // no se envía en peticiones POST desde otras webs
]);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <title>Cookies</title>
</head>
<body class="bg-light">
<div class="container mt-3">
    <p class="alert alert-info"><?= e($mensaje) ?></p>
    <h4 class="mt-3 text-center fw-bold">Cookies: última visita</h4>
    <div class="row">
        <div class="col-md-4 fw-bold">Nombre de usuario:</div>
        <div class="col-md-8"><?= e($usuario) ?></div>
    </div>
    <div class="row">
        <div class="col-md-4 fw-bold">Cookie que se guarda:</div>
        <div class="col-md-8"><code><?= e($nombreCookie) ?></code></div>
    </div>
</div>
</body>
</html>
