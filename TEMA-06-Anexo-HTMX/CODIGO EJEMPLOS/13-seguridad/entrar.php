<?php
/*
 * 13-seguridad/entrar.php
 * POST (+ token CSRF): "entra" como María, del profesorado. Es una SIMULACIÓN para la demostración (sin
 * contraseña); el login de verdad, con password_verify, está en 12-valoraciones/login.php.
 * Responde HX-Refresh: true para recargar la página con la sesión nueva.
 */
declare(strict_types=1);

require __DIR__ . '/funciones.php';

exigirPostConCsrf();
session_regenerate_id(true);
$_SESSION['nombre'] = 'María';
$_SESSION['rol'] = 'profesorado';
header('HX-Refresh: true');
