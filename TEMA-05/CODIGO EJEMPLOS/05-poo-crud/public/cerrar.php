<?php
/* cerrar.php — Cierra la sesión por completo (por POST) y vuelve al listado como invitado. */
declare(strict_types=1);
require __DIR__ . '/../comun.php';

$_SESSION = [];
$p = session_get_cookie_params();
setcookie(session_name(), '', ['expires' => time() - 42000, 'path' => $p['path'], 'domain' => $p['domain'],
    'secure' => $p['secure'], 'httponly' => $p['httponly'], 'samesite' => $p['samesite']]);
session_destroy();
redirigir('login.php');
