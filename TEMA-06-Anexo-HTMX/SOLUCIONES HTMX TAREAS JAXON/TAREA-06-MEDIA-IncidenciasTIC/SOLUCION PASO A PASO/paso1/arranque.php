<?php
/*
 * arranque.php: lo incluye cada página y cada endpoint de public/ antes de nada. No escribe nada en la salida
 * (después vienen header() y las cabeceras HX-* de las respuestas a htmx).
 * Sin Jaxon no hay dependencias, así que no hace falta Composer: las clases se cargan con un autoload propio.
 */
// TODO: cargar config.php, registrar un autoload propio (PSR-4 a mano: Tic\Modelo\Usuario -> src/Modelo/Usuario.php) y cargar las funciones

// TODO: errores inesperados (por ejemplo, MariaDB parado): el detalle con error_log y al usuario un mensaje sin datos técnicos

// TODO: iniciar la sesión (en todas las peticiones, también en las de htmx)
