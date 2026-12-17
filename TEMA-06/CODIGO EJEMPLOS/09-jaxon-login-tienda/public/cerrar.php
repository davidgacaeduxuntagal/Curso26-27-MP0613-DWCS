<?php
/* 09-jaxon-login-tienda/public/cerrar.php — Cierra la sesión (solo con POST, desde el botón "Salir") y vuelve al login. */
declare(strict_types=1);

session_start();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $_SESSION = [];
    session_destroy();
}
header('Location: login.php');
exit;
