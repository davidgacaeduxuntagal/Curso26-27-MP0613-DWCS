<?php
/*
 * src/Sesion.php: la sesión del usuario. En $_SESSION solo se guarda su id (y el token CSRF); el nombre y el rol se
 * leen de la base de datos en cada petición, también en las que hace htmx.
 */
// TODO: final class Sesion con métodos static
    // TODO: public static iniciar(): void -> session_start con cookie httponly, SameSite=Lax y modo estricto
        // TODO: sesión caducada: si lleva más de INACTIVIDAD segundos sin peticiones, se olvida quién era
    // TODO: public static entrar(Usuario $usuario): void -> nuevo id de sesión y guardar el id del usuario
    // TODO: public static salir(): void -> vaciar $_SESSION, borrar la cookie y destruir la sesión
    // TODO: public static usuario(): ?Usuario -> el usuario de la sesión (leído de la base de datos una vez por petición) o null
    // TODO: public static token(): string -> el token CSRF de la sesión (se crea la primera vez con random_bytes)
    // TODO: public static tokenValido(mixed $token): bool -> el que llega (cabecera o campo) es el de la sesión (hash_equals)
