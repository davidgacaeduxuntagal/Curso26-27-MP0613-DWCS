<?php
/*
 * src/funciones.php: funciones comunes de las páginas y de los fragmentos que pide htmx: escapar, leer y validar
 * lo que llega, responder con un error y las comprobaciones de seguridad que se repiten en CADA endpoint.
 */
// TODO: función e(string $texto): string -> htmlspecialchars con ENT_QUOTES, ENT_SUBSTITUTE y UTF-8

// TODO: función esPeticionHtmx(): bool -> la ha hecho htmx (cabecera HX-Request) y no es una restauración del historial

// TODO: función leerId(mixed $valor): ?int -> un entero mayor que 0 o null (también con '', 'abc', '1.5' o un array)

// TODO: función leerCuerpo(): array -> los campos de una petición PUT, que PHP no pone en $_POST

// TODO: función terminar(int $codigo, string $mensaje): never -> responde con un código de error y un mensaje sin datos técnicos
    // TODO: a htmx, el mensaje en texto plano (no es una página: no se intercambia, pero se ve en la pestaña Red)

// TODO: función exigirUsuario(): Usuario -> el usuario de la sesión; si no hay, al login (y se termina)
        // TODO: sesión caducada en una petición de htmx: 401 y HX-Redirect (un Location lo seguiría el XHR y el login acabaría dentro de la tabla)

// TODO: función exigirEncargado(Usuario $usuario): void -> 403 si su rol no puede cambiar las unidades

// TODO: función exigirToken(): void -> 403 si la cabecera X-CSRF-Token (la pone hx-headers) no es la de la sesión

// TODO: función exigirMetodo(string $metodo): void -> 405 (con la cabecera Allow) si la petición usa otro método
