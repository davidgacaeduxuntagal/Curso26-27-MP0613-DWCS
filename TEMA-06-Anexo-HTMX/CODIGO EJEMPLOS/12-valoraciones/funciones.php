<?php
/*
 * 12-valoraciones/funciones.php
 * Lo que comparten las páginas: sesión, e(), ¿es htmx?, token CSRF y comprobar la sesión en cada petición.
 */
declare(strict_types=1);

require_once __DIR__ . '/conexion.php';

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

/** Token CSRF de la cabecera X-CSRF-Token (htmx, hx-headers del <body>) o del campo _csrf (formulario normal). */
function comprobarCsrf(): void
{
    $enviado = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? $_POST['_csrf'] ?? '';
    if (!is_string($enviado) || !hash_equals(tokenCsrf(), $enviado)) {
        http_response_code(403);
        exit('Petición no válida (falta el token CSRF).');
    }
}

function exigirPost(): void
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        header('Allow: POST');
        exit('Método no permitido.');
    }
}

/**
 * Usuario de la sesión. Si no hay sesión: a htmx, 401 + HX-Redirect (htmx hace una navegación completa a
 * login.php); a una petición normal, Location. Se llama en CADA petición: cualquiera puede fabricar una
 * petición a votar.php sin pasar por el listado.
 */
function exigirSesion(): string
{
    $usuario = $_SESSION['usu'] ?? null;
    if (!is_string($usuario)) {
        if (esPeticionHtmx()) {
            http_response_code(401);
            header('HX-Redirect: login.php');
        } else {
            header('Location: login.php', true, 303);
        }
        exit;
    }
    return $usuario;
}
