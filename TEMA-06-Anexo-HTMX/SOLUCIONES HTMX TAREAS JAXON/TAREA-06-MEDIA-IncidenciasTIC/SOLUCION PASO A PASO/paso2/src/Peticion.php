<?php
/*
 * src/Peticion.php: lo que comparten los endpoints de htmx (public/filtrar.php, crear.php...): comprobar la sesión,
 * el método y el token CSRF, leer un campo, validar un id y responder con un aviso.
 *  - Con Jaxon esto estaba en AyudasTablon, una clase que NO se registraba para que el navegador no pudiera llamar
 *    a sus métodos. Con htmx no hay "clase registrada": el navegador solo puede pedir los ficheros de public/, y
 *    esta clase está en src/, fuera de public/ (en el servidor de verdad, la raíz web es public/).
 *  - Todo lo que llega en $_GET, $_POST y en las cabeceras viene del navegador: cualquiera puede repetir la
 *    petición desde la pestaña Red o con curl, con otros valores y SIN htmx. Cada endpoint lo comprueba todo.
 */

// TODO: final class Peticion con métodos static
    // TODO: public static esHtmx(): bool -> ¿la ha hecho htmx? (cabecera HX-Request; solo para decidir QUÉ se responde, nunca como seguridad)
    // TODO: public static usuario(): Usuario -> el de la sesión; si no hay, 401 + HX-Redirect al login (o Location si no es htmx) y termina
    // TODO: public static exigirMetodo(string $metodo): void -> 405 "Petición no válida." si la petición no llega con ese método
    // TODO: public static exigirToken(): void -> el token CSRF de la cabecera X-CSRF-Token (lo pone hx-headers) debe ser el de la sesión; si no, 403
    // TODO: public static aviso(int $codigo, string $texto): never -> responde con el código y el error en el párrafo #mensaje (HX-Retarget + HX-Reswap) y termina
    // TODO: public static texto(array $valores, string $campo): string -> el campo como texto sin espacios a los lados ('' si falta o es un array)
    // TODO: public static id(mixed $valor): ?int -> un id válido (entero mayor que 0) o null
