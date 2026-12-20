<?php
/*
 * Prestamos\Http\Peticion: la petición que llega a la API (método, ruta, parámetros de la consulta, cabeceras y
 * cuerpo), leída UNA vez de $_SERVER, $_GET y php://input. Los controladores trabajan con este objeto y no con
 * las variables globales.
 */

// TODO: final class Peticion: método, ruta, consulta, cabeceras (en minúsculas), cuerpo y parámetros de la ruta
    // TODO: public ?array $usuario -> el usuario del token (id, usuario, nombre, rol) o null en las rutas públicas
    // TODO: public static function desdeGlobales(): self -> la petición actual a partir de $_SERVER, $_GET y php://input
    // TODO: public function cabecera(string $nombre): ?string -> el valor de una cabecera (sin distinguir mayúsculas) o null
    // TODO: public function json(): array -> el cuerpo como array: 415 si no se envía como JSON; 400 si el JSON está mal formado o no es un objeto
    // TODO: public function etagCoincide(string $cabecera, string $etag): bool -> si If-None-Match o If-Match contiene ese ETag (o *)
