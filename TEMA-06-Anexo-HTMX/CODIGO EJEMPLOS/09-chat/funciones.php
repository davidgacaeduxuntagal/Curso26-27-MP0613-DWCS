<?php
/*
 * 09-chat/funciones.php
 * Lo que comparten las páginas del chat: sesión, escapar, ¿es htmx?, token CSRF y el fichero de mensajes.
 *
 * Los mensajes se guardan en un fichero JSON. Se crea solo, la primera vez, copiando datos/chat-inicial.json.
 * Por defecto está en la carpeta datos/ del ejemplo (el servidor necesita permiso de escritura; en Linux, el
 * usuario del servidor web); con la variable de entorno DATOS_EJEMPLOS se puede poner en otra carpeta.
 *
 * Dos usuarios pueden escribir a la vez: para no perder mensajes, el fichero se lee y se escribe con flock()
 * (LOCK_EX mientras se modifica, LOCK_SH mientras se lee).
 */
declare(strict_types=1);

date_default_timezone_set('Europe/Madrid');
session_start(['cookie_httponly' => true, 'cookie_samesite' => 'Lax', 'use_strict_mode' => true]);

const MAX_MENSAJES = 100;          // los que se guardan en el fichero
const MAX_LONGITUD = 200;          // caracteres por mensaje

function e(string|int|float $texto): string
{
    return htmlspecialchars((string) $texto, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** ¿Petición de htmx (y no restauración del historial)? Solo para elegir la respuesta, nunca como seguridad. */
function esPeticionHtmx(): bool
{
    return ($_SERVER['HTTP_HX_REQUEST'] ?? '') === 'true'
        && ($_SERVER['HTTP_HX_HISTORY_RESTORE_REQUEST'] ?? '') !== 'true';
}

/** Token CSRF de la sesión (se crea la primera vez). */
function tokenCsrf(): string
{
    return $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
}

/**
 * Comprueba el token CSRF: con htmx llega en la cabecera X-CSRF-Token (hx-headers del <body>); sin JavaScript,
 * en el campo oculto _csrf del formulario. Si falta o no coincide, responde 403 y termina.
 */
function comprobarCsrf(): void
{
    $enviado = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? $_POST['_csrf'] ?? '';
    if (!is_string($enviado) || !hash_equals(tokenCsrf(), $enviado)) {
        http_response_code(403);
        exit('Petición no válida (falta el token CSRF).');
    }
}

/** Solo se aceptan peticiones POST (los cambios de datos nunca por GET). */
function exigirPost(): void
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        header('Allow: POST');
        exit('Método no permitido.');
    }
}

/** Alias del usuario (guardado en la sesión) o null si todavía no ha entrado al chat. */
function aliasActual(): ?string
{
    $alias = $_SESSION['alias'] ?? null;
    return is_string($alias) ? $alias : null;
}

/**
 * Sin alias en la sesión no se puede usar el chat: a htmx se le pide que vaya a index.php con HX-Redirect
 * (htmx hace una navegación completa); a una petición normal, con Location.
 */
function exigirAlias(): string
{
    $alias = aliasActual();
    if ($alias === null) {
        if (esPeticionHtmx()) {
            http_response_code(401);
            header('HX-Redirect: index.php');     // htmx la atiende aunque el código sea 401
        } else {
            header('Location: index.php', true, 303);
        }
        exit;
    }
    return $alias;
}

/** Ruta del fichero del chat; si no existe, se crea copiando el inicial. */
function rutaChat(): string
{
    $carpeta = getenv('DATOS_EJEMPLOS') ?: __DIR__ . '/datos';
    $ruta = $carpeta . '/chat.json';
    if (!is_file($ruta)) {
        copy(__DIR__ . '/datos/chat-inicial.json', $ruta);
    }
    return $ruta;
}

/** @return array{abierto: bool, ultimo_id: int, mensajes: list<array{id: int, alias: string, texto: string, hora: string}>} */
function leerChat(): array
{
    $f = fopen(rutaChat(), 'r');
    flock($f, LOCK_SH);                   // espera si alguien está escribiendo
    $json = stream_get_contents($f);
    flock($f, LOCK_UN);
    fclose($f);
    return json_decode($json, true, flags: JSON_THROW_ON_ERROR);
}

/**
 * Lee el chat, le aplica $cambio y lo guarda, todo con el fichero bloqueado (nadie más puede leerlo ni
 * escribirlo a la vez). Devuelve el chat ya cambiado.
 */
function modificarChat(callable $cambio): array
{
    $f = fopen(rutaChat(), 'c+');          // lectura y escritura, sin borrar el contenido al abrir
    flock($f, LOCK_EX);
    $chat = json_decode(stream_get_contents($f), true, flags: JSON_THROW_ON_ERROR);
    $chat = $cambio($chat);
    ftruncate($f, 0);
    rewind($f);
    fwrite($f, json_encode($chat, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR));
    fflush($f);
    flock($f, LOCK_UN);
    fclose($f);
    return $chat;
}

/** Limpia un texto: una sola línea, sin espacios sobrantes. */
function limpiarTexto(mixed $texto): string
{
    return is_string($texto) ? trim(preg_replace('/\s+/u', ' ', $texto) ?? '') : '';
}
