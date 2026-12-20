<?php
/*
 * arranque.php — Lo incluye public/index.php en todas las peticiones: configuración, autoload de Composer,
 * manejador de excepciones y funciones comunes.
 */

// TODO: cargar la configuración y el autoload de Composer (Secretaria\ → src/)

// TODO: manejador de excepciones: el detalle va al registro (error_log), al usuario un 500 sin datos técnicos

// TODO: función carpetaBase(): string -> '' con php -S; '/secretaria/public' si está en una subcarpeta de Apache

// TODO: función rutaPedida(): string -> la ruta sin la consulta ni la carpeta base (/api/v1/tokens)

// TODO: función cabeceraAutorizacion(): string -> la cabecera Authorization de la petición ('' si no llega)

// TODO: función e(): escapar un texto para el HTML

// TODO: función irA(string $url): redirigir (siempre seguido de exit)

// TODO: función vista(string $nombre, array $datos): mostrar una plantilla de vistas/ con esos datos
