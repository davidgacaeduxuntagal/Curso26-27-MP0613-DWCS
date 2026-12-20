<?php
/*
 * Perdidos\Sesion: todo lo que la aplicación guarda en $_SESSION pasa por aquí:
 *  - datos "flash": una página los guarda y redirige; la siguiente los saca (y se borran: salen una sola vez);
 *  - el conserje identificado;
 *  - el token CSRF de los formularios POST.
 * La sesión la inicia arranque.php con session_start().
 */
// tipos estrictos y namespace Perdidos
declare(strict_types=1);

namespace Perdidos;

// final class Sesion: métodos static sobre $_SESSION
final class Sesion
{
    // public static function flash(string $clave, mixed $valor): void -> guarda un dato para la petición siguiente
    public static function flash(string $clave, mixed $valor): void
    {
        $_SESSION['flash'][$clave] = $valor;
    }

    // public static function sacar(string $clave): mixed -> devuelve el dato flash (o null) y lo borra
    public static function sacar(string $clave): mixed
    {
        $valor = $_SESSION['flash'][$clave] ?? null;
        unset($_SESSION['flash'][$clave]);
        return $valor;
    }

    // public static function mensaje(string $tipo, string $texto): void -> mensaje flash; tipo: ok, aviso o error (clase CSS)
    public static function mensaje(string $tipo, string $texto): void
    {
        self::flash('mensaje', ['tipo' => $tipo, 'texto' => $texto]);
    }

    // public static function conserje(): ?array -> ['usuario' => ..., 'nombre' => ...] del conserje identificado, o null
    public static function conserje(): ?array
    {
        $conserje = $_SESSION['conserje'] ?? null;
        return is_array($conserje) ? $conserje : null;
    }

    // public static function entrar(Conserje $conserje): void -> nuevo id de sesión (contra la fijación de sesión) y guardar al conserje
    public static function entrar(Conserje $conserje): void
    {
        session_regenerate_id(true);
        // en la sesión se guarda un array y no el objeto: así la sesión no depende de la clase
        $_SESSION['conserje'] = ['usuario' => $conserje->usuario, 'nombre' => $conserje->nombre];
    }

    // public static function salir(): void -> vaciar la sesión, borrar su cookie y destruirla
    public static function salir(): void
    {
        $_SESSION = [];
        $p = session_get_cookie_params();
        setcookie(session_name(), '', [
            'expires'  => time() - 3600,                 // una fecha pasada: el navegador la borra
            'path'     => $p['path'],
            'domain'   => $p['domain'],
            'secure'   => $p['secure'],
            'httponly' => $p['httponly'],
            'samesite' => $p['samesite'],
        ]);
        session_destroy();
    }

    // public static function token(): string -> el token CSRF de la sesión (se crea la primera vez con random_bytes)
    public static function token(): string
    {
        if (!isset($_SESSION['token']) || !is_string($_SESSION['token'])) {
            $_SESSION['token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['token'];
    }

    // public static function tokenValido(mixed $token): bool -> ¿el token del formulario es el de la sesión? (hash_equals)
    public static function tokenValido(mixed $token): bool
    {
        return is_string($token) && isset($_SESSION['token']) && hash_equals($_SESSION['token'], $token);
    }
}
