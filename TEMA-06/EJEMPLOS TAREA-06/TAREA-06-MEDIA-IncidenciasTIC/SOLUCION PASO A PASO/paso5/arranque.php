<?php
/*
 * arranque.php: lo incluye cada página de public/ antes de nada. No escribe nada en la salida (después vienen
 * header() y las respuestas de Jaxon).
 */
// cargar config.php y el autoload de Composer (las clases de src/, las funciones y Jaxon)
require __DIR__ . '/config.php';
require __DIR__ . '/vendor/autoload.php';

use Tic\Modelo\Sesion;

date_default_timezone_set('Europe/Madrid');

// errores inesperados (por ejemplo, MariaDB parado): el detalle con error_log y al usuario un mensaje sin datos técnicos
set_exception_handler(function (Throwable $e): void {
    error_log((string) $e);
    http_response_code(500);
    echo '<!DOCTYPE html><html lang="es"><head><meta charset="UTF-8"><title>Error</title></head>'
        . '<body><p>No se ha podido completar la operación. Inténtalo más tarde.</p></body></html>';
});

// iniciar la sesión (en todas las peticiones, también en las de Jaxon)
Sesion::iniciar();
