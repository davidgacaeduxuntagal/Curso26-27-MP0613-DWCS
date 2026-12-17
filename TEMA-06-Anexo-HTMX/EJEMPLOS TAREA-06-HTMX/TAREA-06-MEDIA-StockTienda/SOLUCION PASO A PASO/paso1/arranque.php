<?php
/*
 * arranque.php: lo incluye cada página de public/ antes de nada. No escribe nada en la salida (después vienen
 * header(), la cabecera HX-Redirect...). Sin Composer: son cuatro clases y dos ficheros de funciones, así que
 * basta con require (con Composer pondrías "autoload" en composer.json y require 'vendor/autoload.php').
 */
// TODO: cargar config.php, las clases de src/ y las funciones

// TODO: errores inesperados (por ejemplo, MariaDB parado): el detalle con error_log y al usuario un mensaje sin datos técnicos

// TODO: iniciar la sesión (en todas las peticiones, también en las que hace htmx)
