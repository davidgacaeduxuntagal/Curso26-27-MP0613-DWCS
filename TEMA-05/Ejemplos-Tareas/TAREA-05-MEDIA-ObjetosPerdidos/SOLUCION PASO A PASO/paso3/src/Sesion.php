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

    // TODO: public static function conserje(): ?array -> ['usuario' => ..., 'nombre' => ...] del conserje identificado, o null

    // TODO: public static function entrar(Conserje $conserje): void -> nuevo id de sesión (contra la fijación de sesión) y guardar al conserje

    // TODO: public static function salir(): void -> vaciar la sesión, borrar su cookie y destruirla

    // TODO: public static function token(): string -> el token CSRF de la sesión (se crea la primera vez con random_bytes)

    // TODO: public static function tokenValido(mixed $token): bool -> ¿el token del formulario es el de la sesión? (hash_equals)
}
