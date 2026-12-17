<?php
/*
 * arranque.php: lo incluye cada página y cada endpoint de public/ antes de nada. No escribe nada en la salida
 * (después vienen header() y las cabeceras HX-* de las respuestas a htmx).
 * Sin Jaxon no hay dependencias, así que no hace falta Composer: las clases se cargan con un autoload propio.
 */
// cargar config.php, registrar un autoload propio (PSR-4 a mano: Tic\Modelo\Usuario -> src/Modelo/Usuario.php) y cargar las funciones
require __DIR__ . '/config.php';

spl_autoload_register(function (string $clase): void {
    $prefijo = 'Tic\\';
    if (str_starts_with($clase, $prefijo)) {
        $fichero = __DIR__ . '/src/' . str_replace('\\', '/', substr($clase, strlen($prefijo))) . '.php';
        if (is_file($fichero)) {
            require $fichero;
        }
    }
});

require __DIR__ . '/src/funciones.php';

use Tic\Modelo\Sesion;

date_default_timezone_set('Europe/Madrid');

// errores inesperados (por ejemplo, MariaDB parado): el detalle con error_log y al usuario un mensaje sin datos técnicos
set_exception_handler(function (Throwable $e): void {
    error_log((string) $e);
    http_response_code(500);        // htmx 2 no intercambia las respuestas 5xx: en una petición de htmx no se ve nada
    echo '<!DOCTYPE html><html lang="es"><head><meta charset="UTF-8"><title>Error</title></head>'
        . '<body><p>No se ha podido completar la operación. Inténtalo más tarde.</p></body></html>';
});

// iniciar la sesión (en todas las peticiones, también en las de htmx)
Sesion::iniciar();
