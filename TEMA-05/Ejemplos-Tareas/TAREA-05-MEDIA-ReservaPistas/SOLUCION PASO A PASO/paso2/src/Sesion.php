<?php
/*
 * Polideportivo\Sesion: todo lo que tiene que ver con $_SESSION: iniciar la sesión, entrar y salir, quién es el
 * usuario conectado, el control de acceso, el token CSRF y los mensajes flash. Solo métodos static.
 * En la sesión se guarda solo el id del usuario; sus datos se leen de la base de datos en cada petición.
 */

// TODO: final class Sesion
    // TODO: private static ?Usuario $usuario y bool $cargado -> el usuario de esta petición (se busca una sola vez)
    // TODO: public static function iniciar(): void -> session_start() con opciones seguras (si no está ya iniciada)
    // TODO: public static function entrar(Usuario $usuario): void -> session_regenerate_id(true), guardar su id y un token CSRF nuevo
    // TODO: public static function salir(): void -> vaciar $_SESSION, borrar la cookie de la sesión y session_destroy()
    // TODO: public static function usuario(): ?Usuario -> el usuario conectado (o null)
    // TODO: public static function exigirLogin(): Usuario -> si no hay nadie conectado, aviso y a login.php
    // TODO: public static function exigirAdmin(): Usuario -> exigirLogin() y, si no es administrador, error 403
    // TODO: public static function tokenCsrf(): string -> el token de la sesión (lo crea con random_bytes() la primera vez)
    // TODO: public static function comprobarCsrf(): void -> si el token del POST no es el de la sesión (hash_equals), error 400
    // TODO: public static function flash(string $tipo, string $texto): void -> mensaje para la página siguiente (ok, error, aviso)
    // TODO: public static function leerFlash(): ?array -> devuelve el mensaje (o null) y lo borra: se ve una sola vez
