<?php
/*
 * src/Sesion.php: la sesión del usuario. En $_SESSION solo se guarda su id (y el token CSRF); el nombre y el rol se
 * leen de la base de datos en cada petición, también en las que hace htmx.
 */
// final class Sesion con métodos static
declare(strict_types=1);

final class Sesion
{
    private static ?Usuario $usuario = null;

    // public static iniciar(): void -> session_start con cookie httponly, SameSite=Lax y modo estricto
    public static function iniciar(): void
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start([
                'cookie_httponly' => true,           // JavaScript (tampoco htmx) no puede leer la cookie
                'cookie_samesite' => 'Lax',          // la cookie no viaja en un POST o un PUT que venga de otra web
                'use_strict_mode' => true,           // no se aceptan ids de sesión inventados
            ]);
        }
        // sesión caducada: si lleva más de INACTIVIDAD segundos sin peticiones, se olvida quién era
        $ahora = time();
        if (is_int($_SESSION['ultima'] ?? null) && $ahora - $_SESSION['ultima'] > INACTIVIDAD) {
            $_SESSION = [];
        }
        $_SESSION['ultima'] = $ahora;
    }

    // public static entrar(Usuario $usuario): void -> nuevo id de sesión y guardar el id del usuario
    public static function entrar(Usuario $usuario): void
    {
        session_regenerate_id(true);              // contra la fijación de sesión: otro id después de entrar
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

    // public static token(): string -> el token CSRF de la sesión (se crea la primera vez con random_bytes)
    public static function token(): string
    {
        if (!is_string($_SESSION['csrf'] ?? null)) {
            $_SESSION['csrf'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf'];
    }

    // public static tokenValido(mixed $token): bool -> el que llega (cabecera o campo) es el de la sesión (hash_equals)
    public static function tokenValido(mixed $token): bool
    {
        return is_string($token) && is_string($_SESSION['csrf'] ?? null) && hash_equals($_SESSION['csrf'], $token);
    }
}
