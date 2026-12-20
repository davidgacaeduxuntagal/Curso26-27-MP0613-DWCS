<?php
/*
 * QuizAula\Sesion: todo lo que tiene que ver con $_SESSION. En la sesión solo se guarda QUIÉN es este navegador:
 * su rol ('profesor' o 'alumno') y su id (el del profesor o el del jugador), y el token CSRF de sus peticiones. Lo
 * demás (la partida, las preguntas, las respuestas) está en la base de datos, porque lo comparten todos los
 * navegadores de la clase. Lo que ya tiene cada pantalla tampoco se guarda aquí: lo envía el propio navegador.
 */

// TODO: final class Sesion
    // TODO: constantes PROFESOR = 'profesor' y ALUMNO = 'alumno' (los dos roles)
    // TODO: public static function iniciar(): void -> session_start() con cookie_httponly, cookie_samesite Lax y use_strict_mode
    // TODO: public static function entrar(string $rol, int $id): void -> session_regenerate_id(true) y guardar SOLO el rol y el id
    // TODO: public static function id(string $rol): ?int -> el id guardado si la sesión es de ESE rol; si no, null
    // TODO: public static function salir(): void -> vaciar $_SESSION, borrar la cookie de la sesión y session_destroy()
    // TODO: public static function token(): string -> el token CSRF de la sesión (se crea la primera vez con random_bytes)
    // TODO: public static function tokenValido(mixed $token): bool -> el que llega (cabecera o campo oculto) es el de la sesión (hash_equals)
