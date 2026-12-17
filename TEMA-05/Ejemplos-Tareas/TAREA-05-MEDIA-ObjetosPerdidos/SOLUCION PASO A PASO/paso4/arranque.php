<?php
/*
 * arranque.php: lo primero que incluye cada página de public/. Carga el autoload de Composer y la configuración,
 * decide qué ve el usuario si algo falla, inicia la sesión y define dos funciones auxiliares.
 * Las clases están en src/ (namespace Perdidos\, autoload PSR-4 de composer.json) y las plantillas en views/.
 */
declare(strict_types=1);

// cargar el autoload de Composer (nuestras clases Perdidos\... y las de las librerías) y la configuración
require __DIR__ . '/vendor/autoload.php';
require __DIR__ . '/config.php';

// si algo falla (p. ej. la base de datos), el detalle técnico va al registro de errores y el usuario ve un aviso sencillo
set_exception_handler(function (Throwable $e): void {
    error_log((string) $e);
    http_response_code(500);
    echo '<!DOCTYPE html><html lang="es"><head><meta charset="UTF-8"><title>Error</title></head><body>'
        . '<h1>Ahora mismo no se puede atender la petición</h1>'
        . '<p>Comprueba que MySQL está en marcha y que has importado <code>perdidos.sql</code>.</p></body></html>';
});

// iniciar la sesión (antes de cualquier salida): cookie solo para HTTP, SameSite=Lax y modo estricto
session_start([
    'cookie_httponly' => true,
    'cookie_samesite' => 'Lax',
    'use_strict_mode' => true,
]);

// función auxiliar irA(): redirigir a otra página y terminar (header() siempre seguido de exit)
function irA(string $pagina): never
{
    header("Location: $pagina");
    exit;
}

// función auxiliar campo(): un campo de $_GET o $_POST como texto sin espacios a los lados ('' si falta o si llega como array)
function campo(array $origen, string $nombre): string
{
    $valor = $origen[$nombre] ?? '';
    return is_string($valor) ? trim($valor) : '';
}
