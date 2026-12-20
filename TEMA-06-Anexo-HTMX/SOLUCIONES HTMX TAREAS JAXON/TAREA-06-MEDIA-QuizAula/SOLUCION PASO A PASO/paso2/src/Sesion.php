<?php
/*
 * QuizAula\Sesion: todo lo que tiene que ver con $_SESSION. En la sesión solo se guarda QUIÉN es este navegador:
 * su rol ('profesor' o 'alumno') y su id (el del profesor o el del jugador), y el token CSRF de sus peticiones. Lo
 * demás (la partida, las preguntas, las respuestas) está en la base de datos, porque lo comparten todos los
 * navegadores de la clase. Lo que ya tiene cada pantalla tampoco se guarda aquí: lo envía el propio navegador.
 */
declare(strict_types=1);

namespace QuizAula;

// final class Sesion
final class Sesion
{
    // constantes PROFESOR = 'profesor' y ALUMNO = 'alumno' (los dos roles)
    public const PROFESOR = 'profesor';
    public const ALUMNO = 'alumno';

    // public static function iniciar(): void -> session_start() con cookie_httponly, cookie_samesite Lax y use_strict_mode
    public static function iniciar(): void
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start([
                'cookie_httponly' => true,      // JavaScript no puede leer la cookie de la sesión
                'cookie_samesite' => 'Lax',     // no se envía en los POST que vienen de otras webs (CSRF)
                'use_strict_mode' => true,      // no acepta identificadores de sesión inventados
            ]);
        }
    }

    // public static function entrar(string $rol, int $id): void -> session_regenerate_id(true) y guardar SOLO el rol y el id
    public static function entrar(string $rol, int $id): void
    {
        session_regenerate_id(true);            // identificador nuevo al cambiar de privilegios (fijación de sesión)
        $_SESSION = ['rol' => $rol, 'id' => $id];   // lo de antes (otro rol, el token...) se olvida
    }

    // public static function id(string $rol): ?int -> el id guardado si la sesión es de ESE rol; si no, null
    public static function id(string $rol): ?int
    {
        if (($_SESSION['rol'] ?? null) !== $rol || !is_int($_SESSION['id'] ?? null)) {
            return null;
        }
        return $_SESSION['id'];
    }

    // public static function salir(): void -> vaciar $_SESSION, borrar la cookie de la sesión y session_destroy()
    public static function salir(): void
    {
        $_SESSION = [];
        $p = session_get_cookie_params();
        setcookie(session_name(), '', [
            'expires' => time() - 3600,         // una fecha pasada: el navegador la borra
            'path' => $p['path'],
            'domain' => $p['domain'],
            'secure' => $p['secure'],
            'httponly' => $p['httponly'],
            'samesite' => $p['samesite'],
        ]);
        session_destroy();
    }

    // public static function token(): string -> el token CSRF de la sesión (se crea la primera vez con random_bytes)
    public static function token(): string
    {
        if (!is_string($_SESSION['csrf'] ?? null)) {
            $_SESSION['csrf'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf'];
    }

    // public static function tokenValido(mixed $token): bool -> el que llega (cabecera o campo oculto) es el de la sesión (hash_equals)
    public static function tokenValido(mixed $token): bool
    {
        return is_string($token) && is_string($_SESSION['csrf'] ?? null) && hash_equals($_SESSION['csrf'], $token);
    }
}
