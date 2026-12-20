<?php
/*
 * Polideportivo\Sesion: todo lo que tiene que ver con $_SESSION: iniciar la sesión, entrar y salir, quién es el
 * usuario conectado, el control de acceso, el token CSRF y los mensajes flash. Solo métodos static.
 * En la sesión se guarda solo el id del usuario; sus datos se leen de la base de datos en cada petición.
 */
declare(strict_types=1);

namespace Polideportivo;

use Polideportivo\Modelo\Usuario;
use Polideportivo\Repositorio\UsuarioRepositorio;

// final class Sesion
final class Sesion
{
    // private static ?Usuario $usuario y bool $cargado -> el usuario de esta petición (se busca una sola vez)
    private static ?Usuario $usuario = null;
    private static bool $cargado = false;

    // public static function iniciar(): void -> session_start() con opciones seguras (si no está ya iniciada)
    public static function iniciar(): void
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start([
                'cookie_httponly' => true,      // JavaScript no puede leer la cookie de la sesión
                'cookie_samesite' => 'Lax',     // el navegador no la manda en los POST que vienen de otras webs
                'use_strict_mode' => true,      // no acepta identificadores de sesión inventados
            ]);
        }
    }

    // public static function entrar(Usuario $usuario): void -> session_regenerate_id(true), guardar su id y un token CSRF nuevo
    public static function entrar(Usuario $usuario): void
    {
        session_regenerate_id(true);           // identificador nuevo: evita la fijación de sesión
        $_SESSION['usuario_id'] = $usuario->id;
        unset($_SESSION['csrf']);               // con el usuario nuevo, token nuevo
        self::$usuario = $usuario;
        self::$cargado = true;
    }

    // public static function salir(): void -> vaciar $_SESSION, borrar la cookie de la sesión y session_destroy()
    public static function salir(): void
    {
        $_SESSION = [];
        $p = session_get_cookie_params();
        setcookie(session_name(), '', [
            'expires'  => time() - 3600,        // una fecha pasada: el navegador la borra
            'path'     => $p['path'],
            'domain'   => $p['domain'],
            'secure'   => $p['secure'],
            'httponly' => $p['httponly'],
            'samesite' => $p['samesite'],
        ]);
        session_destroy();
        self::$usuario = null;
        self::$cargado = true;
    }

    // public static function usuario(): ?Usuario -> el usuario conectado (o null)
    public static function usuario(): ?Usuario
    {
        if (!self::$cargado) {
            $id = $_SESSION['usuario_id'] ?? null;
            self::$usuario = is_int($id) ? UsuarioRepositorio::buscarPorId($id) : null;
            self::$cargado = true;
        }
        return self::$usuario;
    }

    // public static function exigirLogin(): Usuario -> si no hay nadie conectado, aviso y a login.php
    public static function exigirLogin(): Usuario
    {
        $usuario = self::usuario();
        if ($usuario === null) {
            self::flash('aviso', 'Tienes que iniciar sesión para continuar.');
            header('Location: login.php');
            exit;
        }
        return $usuario;
    }

    // public static function exigirAdmin(): Usuario -> exigirLogin() y, si no es administrador, error 403
    public static function exigirAdmin(): Usuario
    {
        $usuario = self::exigirLogin();
        if (!$usuario->esAdmin()) {
            http_response_code(403);            // 403 Forbidden: sabemos quién eres, pero no puedes entrar
            \vista('error', [
                'titulo'  => 'Acceso no permitido',
                'mensaje' => 'Esta página es solo para el personal del polideportivo.',
            ]);
            exit;
        }
        return $usuario;
    }

    // public static function tokenCsrf(): string -> el token de la sesión (lo crea con random_bytes() la primera vez)
    public static function tokenCsrf(): string
    {
        if (!isset($_SESSION['csrf']) || !is_string($_SESSION['csrf'])) {
            $_SESSION['csrf'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf'];
    }

    // public static function comprobarCsrf(): void -> si el token del POST no es el de la sesión (hash_equals), error 400
    public static function comprobarCsrf(): void
    {
        $enviado = $_POST['csrf'] ?? '';
        if (!is_string($enviado) || !isset($_SESSION['csrf']) || !hash_equals($_SESSION['csrf'], $enviado)) {
            http_response_code(400);            // 400 Bad Request
            \vista('error', [
                'titulo'  => 'Petición rechazada',
                'mensaje' => 'El formulario ha caducado o no es válido. Vuelve a la página, recárgala e inténtalo de nuevo.',
            ]);
            exit;
        }
    }

    // public static function flash(string $tipo, string $texto): void -> mensaje para la página siguiente (ok, error, aviso)
    public static function flash(string $tipo, string $texto): void
    {
        $_SESSION['flash'] = ['tipo' => $tipo, 'texto' => $texto];
    }

    // public static function leerFlash(): ?array -> devuelve el mensaje (o null) y lo borra: se ve una sola vez
    public static function leerFlash(): ?array
    {
        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);
        return is_array($flash) ? $flash : null;
    }
}
