<?php
/*
 * src/Modelo/Sesion.php: la sesión del usuario. En $_SESSION solo se guarda el id; los datos (nombre, rol) se leen
 * de la base de datos en cada petición, también en cada petición de htmx. Guarda además el token CSRF de la sesión.
 */
// TODO: final class Sesion con métodos static
    // TODO: public static iniciar(): void -> session_start con cookie httponly, SameSite=Lax y modo estricto
    // TODO: public static entrar(Usuario $usuario): void -> nuevo id de sesión y guardar el id del usuario
    // TODO: public static salir(): void -> vaciar $_SESSION, borrar la cookie y destruir la sesión
    // TODO: public static usuario(): ?Usuario -> el usuario de la sesión (leído de la base de datos una vez por petición) o null
    // TODO: public static token(): string -> el token CSRF de esta sesión (64 cifras hexadecimales; se crea la primera vez)
