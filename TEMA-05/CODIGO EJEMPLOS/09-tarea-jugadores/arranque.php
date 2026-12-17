<?php
/* arranque.php — Sesión, autoload de Composer, BladeOne y funciones comunes. Devuelve el objeto $blade. */
declare(strict_types=1);

require __DIR__ . '/vendor/autoload.php';

use eftec\bladeone\BladeOne;

session_start();

function redirigir(string $url): never
{
    header("Location: $url");
    exit;
}

/** Mensaje flash: con argumento lo guarda; sin argumento lo devuelve (una sola vez). */
function flash(?string $mensaje = null): ?string
{
    if ($mensaje !== null) {
        $_SESSION['mensaje'] = $mensaje;
        return null;
    }
    $m = $_SESSION['mensaje'] ?? null;
    unset($_SESSION['mensaje']);
    return $m;
}

return new BladeOne(__DIR__ . '/views', __DIR__ . '/cache', BladeOne::MODE_AUTO);
