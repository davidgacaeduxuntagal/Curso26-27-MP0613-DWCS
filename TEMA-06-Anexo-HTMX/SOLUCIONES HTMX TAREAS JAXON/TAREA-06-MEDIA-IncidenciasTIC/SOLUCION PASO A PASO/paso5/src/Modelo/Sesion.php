<?php
/*
 * src/Modelo/Sesion.php: la sesión del usuario. En $_SESSION solo se guarda el id; los datos (nombre, rol) se leen
 * de la base de datos en cada petición, también en cada petición de htmx. Guarda además el token CSRF de la sesión.
 */
// final class Sesion con métodos static
declare(strict_types=1);

namespace Tic\Modelo;

final class Sesion
{
    private static ?Usuario $usuario = null;

    // public static iniciar(): void -> session_start con cookie httponly, SameSite=Lax y modo estricto
    public static function iniciar(): void
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start([
                'cookie_httponly' => true,
                'cookie_samesite' => 'Lax',          // la cookie no viaja en un POST que venga de otra web
                'use_strict_mode' => true,
            ]);
        }
    }

    // public static entrar(Usuario $usuario): void -> nuevo id de sesión y guardar el id del usuario
    public static function entrar(Usuario $usuario): void
    {
        session_regenerate_id(true);
        $_SESSION['usuario_id'] = $usuario->id;
        self::$usuario = $usuario;
    }

    // public static salir(): void -> vaciar $_SESSION, borrar la cookie y destruir la sesión
    public static function salir(): void
    {
        $_SESSION = [];
        $parametros = session_get_cookie_params();
        setcookie(session_name(), '', [
            'expires' => time() - 3600,
            'path' => $parametros['path'],
            'domain' => $parametros['domain'],
            'secure' => $parametros['secure'],
            'httponly' => $parametros['httponly'],
            'samesite' => $parametros['samesite'],
        ]);
        session_destroy();
        self::$usuario = null;
    }

    // public static usuario(): ?Usuario -> el usuario de la sesión (leído de la base de datos una vez por petición) o null
    public static function usuario(): ?Usuario
    {
        if (self::$usuario === null && is_int($_SESSION['usuario_id'] ?? null)) {
            self::$usuario = Usuario::buscarPorId($_SESSION['usuario_id']);
        }
        return self::$usuario;
    }

    // public static token(): string -> el token CSRF de esta sesión (64 cifras hexadecimales; se crea la primera vez)
    public static function token(): string
    {
        if (!is_string($_SESSION['csrf'] ?? null)) {
            $_SESSION['csrf'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf'];
    }
}
