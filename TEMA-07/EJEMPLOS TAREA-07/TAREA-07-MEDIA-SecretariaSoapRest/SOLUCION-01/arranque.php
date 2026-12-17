<?php
/*
 * arranque.php — Lo incluye public/index.php en todas las peticiones: configuración, autoload de Composer,
 * manejador de excepciones y funciones comunes.
 */
declare(strict_types=1);

// cargar la configuración y el autoload de Composer (Secretaria\ → src/)
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/vendor/autoload.php';

// manejador de excepciones: el detalle va al registro (error_log), al usuario un 500 sin datos técnicos
set_exception_handler(function (Throwable $e): void {
    error_log('Secretaría: ' . $e);
    if (!headers_sent()) {
        http_response_code(500);
        header('Content-Type: text/plain; charset=utf-8');
    }
    echo 'Error interno del servidor. Inténtalo más tarde.';
});

// función carpetaBase(): string -> '' con php -S; '/secretaria/public' si está en una subcarpeta de Apache
function carpetaBase(): string
{
    if (PHP_SAPI === 'cli-server') {
        return '';
    }
    return rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/')), '/');
}

// función rutaPedida(): string -> la ruta sin la consulta ni la carpeta base (/api/v1/tokens)
function rutaPedida(): string
{
    $ruta = rawurldecode(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/');
    $base = carpetaBase();
    if ($base !== '' && str_starts_with($ruta, $base)) {
        $ruta = substr($ruta, strlen($base));
    }
    return '/' . trim($ruta, '/');
}

// función cabeceraAutorizacion(): string -> la cabecera Authorization de la petición ('' si no llega)
function cabeceraAutorizacion(): string
{
    // getallheaders() funciona con php -S y con Apache (en algunos servidores $_SERVER no trae Authorization)
    $cabeceras = array_change_key_case(getallheaders(), CASE_LOWER);
    return $cabeceras['authorization'] ?? '';
}

// función e(): escapar un texto para el HTML
function e(mixed $texto): string
{
    return htmlspecialchars((string) $texto, ENT_QUOTES, 'UTF-8');
}

// función irA(string $url): redirigir (siempre seguido de exit)
function irA(string $url): never
{
    header('Location: ' . $url);
    exit;
}

// función vista(string $nombre, array $datos): mostrar una plantilla de vistas/ con esos datos
function vista(string $nombre, array $datos = []): void
{
    extract($datos);                 // los datos los elige el controlador, no vienen de $_GET ni de $_POST
    require __DIR__ . '/vistas/' . $nombre . '.php';
}
