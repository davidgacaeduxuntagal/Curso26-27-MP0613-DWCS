<?php
/*
 * public/logout.php: salir. Solo por POST (un enlace o una imagen con esta URL no cierran la sesión).
 */
// arranque; si es POST, cerrar la sesión y al login con el aviso; si no, al tablón
require __DIR__ . '/../arranque.php';

use Tic\Modelo\Sesion;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    Sesion::salir();
    header('Location: login.php?salida=1');
    exit;
}
header('Location: index.php');
exit;
