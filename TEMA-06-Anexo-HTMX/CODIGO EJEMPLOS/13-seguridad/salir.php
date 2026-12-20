<?php
/* 13-seguridad/salir.php — POST (+ token CSRF): cierra la sesión simulada y recarga la página (HX-Refresh). */
declare(strict_types=1);

require __DIR__ . '/funciones.php';

exigirPostConCsrf();
unset($_SESSION['nombre'], $_SESSION['rol']);
header('HX-Refresh: true');
