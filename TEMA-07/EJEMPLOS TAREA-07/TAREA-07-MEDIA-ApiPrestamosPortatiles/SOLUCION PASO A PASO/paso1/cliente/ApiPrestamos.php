<?php
/*
 * ApiPrestamos: cliente de la API de préstamos con cURL. enviar() hace UNA petición y devuelve
 *     ['estado' => 201, 'cabeceras' => ['location' => '...', 'etag' => '...'], 'datos' => [...]]
 * con el código, las cabeceras (nombre en minúsculas) y el cuerpo JSON decodificado (también el de los errores
 * application/problem+json). Si no se puede conectar con la API, lanza RuntimeException.
 */

// TODO: final class ApiPrestamos: URL base de la API (y, desde el paso del login, el token Bearer)
    // TODO: public function enviar(string $metodo, string $ruta, ?array $json = null, array $cabeceras = []): array -> la petición con cURL: código, cabeceras y JSON de la respuesta
        // TODO: el token, en la cabecera Authorization
        // TODO: el cuerpo, en JSON
    // TODO: public static function mensaje(array $respuesta): string -> el texto de un error de la API (detail o title de problem+json)
