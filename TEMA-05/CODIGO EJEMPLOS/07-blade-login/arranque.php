<?php
/*
 * arranque.php — Lo que comparten todas las páginas de public/: sesión, autoload de Composer, el objeto BladeOne
 * y dos funciones de ayuda. Devuelve el objeto $blade.
 */
declare(strict_types=1);

require __DIR__ . '/vendor/autoload.php';

use eftec\bladeone\BladeOne;

session_start(['cookie_httponly' => true, 'cookie_samesite' => 'Lax', 'use_strict_mode' => true]);

function redirigir(string $url): never
{
    header("Location: $url");
    exit;
}

/** Control de acceso: devuelve el usuario de la sesión o redirige a login.php. */
function exigirLogin(): string
{
    return $_SESSION['nombre'] ?? redirigir('login.php');
}

return new BladeOne(__DIR__ . '/views', __DIR__ . '/cache', BladeOne::MODE_AUTO);
