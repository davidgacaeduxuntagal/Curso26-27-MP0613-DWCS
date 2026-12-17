<?php
/*
 * cerrar.php — Cierra la sesión por completo y vuelve al login.
 *
 * 1) vaciar los datos, 2) borrar la cookie de la sesión en el navegador, 3) destruir la sesión en el servidor.
 * Se llama con POST (botón "Salir"): un simple enlace GET lo podría disparar cualquier otra web.
 */
declare(strict_types=1);
session_start();

$_SESSION = [];
if (ini_get('session.use_cookies')) {
    $p = session_get_cookie_params();
    setcookie(session_name(), '', [
        'expires' => time() - 42000,
        'path' => $p['path'], 'domain' => $p['domain'],
        'secure' => $p['secure'], 'httponly' => $p['httponly'], 'samesite' => $p['samesite'],
    ]);
}
session_destroy();
header('Location: login.php');
exit;
