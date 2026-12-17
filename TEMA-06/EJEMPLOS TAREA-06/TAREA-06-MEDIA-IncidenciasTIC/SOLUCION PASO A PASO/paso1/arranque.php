<?php
/*
 * arranque.php: lo incluye cada página de public/ antes de nada. No escribe nada en la salida (después vienen
 * header() y las respuestas de Jaxon).
 */
// TODO: cargar config.php y el autoload de Composer (las clases de src/, las funciones y Jaxon)

// TODO: errores inesperados (por ejemplo, MariaDB parado): el detalle con error_log y al usuario un mensaje sin datos técnicos

// TODO: iniciar la sesión (en todas las peticiones, también en las de Jaxon)
