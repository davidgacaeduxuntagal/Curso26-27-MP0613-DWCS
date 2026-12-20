<?php
/*
 * 06-login-tienda/cerrar.php
 * Cierra la sesión (solo con POST: un GET no debe cambiar nada) y vuelve al login:
 * con htmx, HX-Redirect; sin JavaScript, Location.
 */
declare(strict_types=1);

require __DIR__ . '/funciones.php';

iniciarSesion();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $_SESSION = [];
    session_destroy();
}
if (esPeticionHtmx()) {
    http_response_code(204);
    header('HX-Redirect: login.php');
} else {
    header('Location: login.php', true, 303);
}
