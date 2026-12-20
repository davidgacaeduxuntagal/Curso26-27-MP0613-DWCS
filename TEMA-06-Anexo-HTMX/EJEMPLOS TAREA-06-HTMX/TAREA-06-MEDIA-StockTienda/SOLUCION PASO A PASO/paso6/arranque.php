<?php
/*
 * arranque.php: lo incluye cada página de public/ antes de nada. No escribe nada en la salida (después vienen
 * header(), la cabecera HX-Redirect...). Sin Composer: son cuatro clases y dos ficheros de funciones, así que
 * basta con require (con Composer pondrías "autoload" en composer.json y require 'vendor/autoload.php').
 */
// cargar config.php, las clases de src/ y las funciones
require __DIR__ . '/config.php';
require __DIR__ . '/src/Conexion.php';
require __DIR__ . '/src/Usuario.php';
require __DIR__ . '/src/Sesion.php';
require __DIR__ . '/src/Stock.php';
require __DIR__ . '/src/funciones.php';
require __DIR__ . '/src/vistas.php';

// errores inesperados (por ejemplo, MariaDB parado): el detalle con error_log y al usuario un mensaje sin datos técnicos
set_exception_handler(function (Throwable $e): void {
    error_log((string) $e);
    terminar(500, 'No se ha podido completar la operación. Inténtalo más tarde.');
});

// iniciar la sesión (en todas las peticiones, también en las que hace htmx)
Sesion::iniciar();
