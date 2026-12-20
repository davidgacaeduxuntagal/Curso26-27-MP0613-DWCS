<?php
/*
 * Prestamos\Http\Respuesta: una respuesta HTTP como objeto (código, cabeceras y cuerpo). Los controladores la
 * construyen y el controlador frontal la envía al final con enviar(). Así se puede ver entera en el depurador
 * antes de que salga nada.
 */

// TODO: final class Respuesta: estado, cabeceras y cuerpo (readonly)
    // TODO: public static function json(mixed $datos, int $estado = 200, array $cabeceras = []): self -> cuerpo JSON legible (con sangría y tildes sin escapar)
    // TODO: public static function problema(int $estado, string $titulo, string $detalle = '', array $errores = [], array $cabeceras = []): self -> error application/problem+json (RFC 9457): type, title, status, detail y errors
    // TODO: public static function vacia(int $estado = 204, array $cabeceras = []): self -> respuesta sin cuerpo (204 al borrar, 304 si no ha cambiado)
    // TODO: public static function recurso(Peticion $peticion, array $datos, int $estado = 200, array $cabeceras = []): self -> un recurso con su ETag; 304 sin cuerpo si el cliente ya tiene esa versión (If-None-Match)
    // TODO: public static function etag(array $datos): string -> "huella" de la versión del recurso, entre comillas: cambia en cuanto cambia cualquier dato
    // TODO: public function enviar(): void -> código, cabeceras y cuerpo (solo en el servidor web y antes de cualquier otra salida)
