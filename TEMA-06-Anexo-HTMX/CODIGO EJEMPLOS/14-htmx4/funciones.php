<?php
/*
 * 14-htmx4/funciones.php
 * Lo que comparten las páginas del ejemplo de htmx 4: sesión, e(), token CSRF, ¿petición parcial? y la cabecera
 * de la página. En el lado del servidor casi nada cambia respecto a htmx 2: el PHP sigue devolviendo HTML.
 */
declare(strict_types=1);

session_start(['cookie_httponly' => true, 'cookie_samesite' => 'Lax', 'use_strict_mode' => true]);

function e(string|int|float $texto): string
{
    return htmlspecialchars((string) $texto, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * ¿Hay que devolver solo un fragmento? htmx 4 sigue enviando HX-Request: true y, además, HX-Request-Type:
 * "partial" (el destino es un trozo de la página) o "full" (el destino es <body>, por ejemplo al restaurar el
 * historial, que en htmx 4 siempre se pide al servidor con HX-History-Restore-Request: true).
 */
function esPeticionParcial(): bool
{
    return ($_SERVER['HTTP_HX_REQUEST'] ?? '') === 'true'
        && ($_SERVER['HTTP_HX_REQUEST_TYPE'] ?? 'partial') === 'partial'
        && ($_SERVER['HTTP_HX_HISTORY_RESTORE_REQUEST'] ?? '') !== 'true';
}

function tokenCsrf(): string
{
    return $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
}

function comprobarCsrf(): void
{
    $enviado = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? $_POST['_csrf'] ?? '';
    if (!is_string($enviado) || !hash_equals(tokenCsrf(), $enviado)) {
        http_response_code(403);
        exit('<p class="mensaje-error">403: falta el token CSRF.</p>');
    }
}

/** Principio de página con htmx 4.0.2. $atributosBody: atributos del <body>, empezando por un espacio. */
function vistaInicioPagina(string $titulo, string $atributosBody = ''): string
{
    $titulo = e($titulo);
    return <<<HTML
        <!DOCTYPE html>
        <html lang="es">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>$titulo</title>
            <link rel="stylesheet" href="estilos.css">
            <!-- htmx 4.0.2 (https://htmx.org, licencia 0BSD): ¡no es la versión del resto de ejemplos! -->
            <script src="js/htmx.min.js"></script>
        </head>
        <body$atributosBody>
        <nav class="menu">
            <a href="index.php">Inicio</a>
            <a href="hola.php">Hola</a>
            <a href="formulario.php">Formulario con 422</a>
            <a href="lista.php">Lista (:inherited)</a>
        </nav>
        <h1>$titulo</h1>
        HTML;
}
