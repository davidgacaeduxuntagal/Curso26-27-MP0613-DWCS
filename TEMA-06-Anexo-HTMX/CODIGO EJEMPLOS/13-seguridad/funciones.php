<?php
/*
 * 13-seguridad/funciones.php
 * Lo que comparten las páginas del ejemplo de seguridad: cabeceras de seguridad (CSP), sesión, e(), CSRF y la
 * vista común de las páginas (con la configuración de htmx en <meta name="htmx-config">).
 */
declare(strict_types=1);

date_default_timezone_set('Europe/Madrid');

/*
 * Content-Security-Policy: el navegador solo ejecuta JavaScript que venga de ficheros de NUESTRO origen
 * (script-src 'self'). Quedan bloqueados los <script> escritos en la página, los atributos onclick / onerror...
 * y eval() / new Function(), que es lo que usa htmx para hx-on, hx-vals="js:..." y los filtros de hx-trigger
 * (keyup[key=='Enter']). style-src 'self' bloquea los <style> y style="..." de la página (por eso se desactiva
 * includeIndicatorStyles, que añade un <style>). connect-src 'self': AJAX solo a nuestro servidor.
 */
header("Content-Security-Policy: default-src 'self'; script-src 'self'; style-src 'self'; img-src 'self'; "
    . "connect-src 'self'; object-src 'none'; base-uri 'self'; form-action 'self'; frame-ancestors 'none'");
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: same-origin');

session_start(['cookie_httponly' => true, 'cookie_samesite' => 'Lax', 'use_strict_mode' => true]);

function e(string|int|float $texto): string
{
    return htmlspecialchars((string) $texto, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function esPeticionHtmx(): bool
{
    return ($_SERVER['HTTP_HX_REQUEST'] ?? '') === 'true'
        && ($_SERVER['HTTP_HX_HISTORY_RESTORE_REQUEST'] ?? '') !== 'true';
}

function tokenCsrf(): string
{
    return $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
}

/** Solo POST y con el token CSRF correcto (cabecera X-CSRF-Token o campo _csrf); si no, 405 / 403 y fin. */
function exigirPostConCsrf(): void
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        header('Allow: POST');
        exit('Método no permitido.');
    }
    $enviado = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? $_POST['_csrf'] ?? '';
    // hash_equals compara en tiempo constante (con === se podría deducir el token midiendo tiempos)
    if (!is_string($enviado) || !hash_equals(tokenCsrf(), $enviado)) {
        http_response_code(403);
        exit('<p class="mensaje-error">403: falta el token CSRF o no es correcto. No se ha cambiado nada.</p>');
    }
}

/*
 * Configuración de htmx para estas páginas (se lee al cargar la página):
 *   allowEval: false        htmx no usa eval / new Function: hx-on, hx-vals="js:..." y los filtros
 *                           [..] de hx-trigger dejan de funcionar (compatible con la CSP de arriba).
 *   allowScriptTags: false  no ejecuta los <script> que vengan en las respuestas.
 *   includeIndicatorStyles: false   no añade su <style> (la CSP lo bloquearía); está en estilos.css.
 *   selfRequestsOnly: true  solo peticiones a nuestro origen (en htmx 2.0.11 ya es el valor por defecto).
 *   responseHandling        los 4xx SÍ se intercambian (para ver los mensajes 401 / 403 / 422 en la página).
 */
const HTMX_CONFIG = [
    'allowEval' => false,
    'allowScriptTags' => false,
    'includeIndicatorStyles' => false,
    'selfRequestsOnly' => true,
    'responseHandling' => [
        ['code' => '204', 'swap' => false],
        ['code' => '[23]..', 'swap' => true],
        ['code' => '4..', 'swap' => true, 'error' => true],
        ['code' => '5..', 'swap' => false, 'error' => true],
    ],
];

/** Página completa: CSP + htmx-config + CSRF en hx-headers del <body>. */
function vistaPagina(string $titulo, string $contenido): string
{
    $config = e(json_encode(HTMX_CONFIG, JSON_THROW_ON_ERROR));
    $cabecera = e(json_encode(['X-CSRF-Token' => tokenCsrf()], JSON_THROW_ON_ERROR));
    $titulo = e($titulo);
    return <<<HTML
        <!DOCTYPE html>
        <html lang="es">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <meta name="htmx-config" content="$config">
            <title>$titulo</title>
            <link rel="stylesheet" href="estilos.css">
            <!-- htmx 2.0.11 (https://htmx.org, licencia 0BSD) -->
            <script src="js/htmx.min.js"></script>
        </head>
        <body hx-headers="$cabecera">
        <nav class="menu">
            <a href="index.php">Inicio</a>
            <a href="comentarios.php">XSS</a>
            <a href="csrf.php">CSRF</a>
            <a href="cabecera-hx.php">HX-Request no es autenticación</a>
            <a href="csp.php">CSP y allowEval</a>
        </nav>
        <h1>$titulo</h1>
        $contenido
        </body>
        </html>
        HTML;
}
