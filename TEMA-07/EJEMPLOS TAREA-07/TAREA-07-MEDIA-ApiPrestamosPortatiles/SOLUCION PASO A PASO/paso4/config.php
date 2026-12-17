<?php
/*
 * config.php — Configuración de la API (la carga public/index.php).
 */
declare(strict_types=1);

// zona horaria y base de datos: fichero SQLite (variable de entorno PRESTAMOS_BD) y script que la crea
date_default_timezone_set('Europe/Madrid');

// Fichero SQLite: por defecto datos/prestamos.sqlite. Con la variable de entorno PRESTAMOS_BD se usa otro (ruta
// absoluta o relativa a esta carpeta): las pruebas automáticas usan cache/pruebas.sqlite, que borran al terminar,
// para empezar siempre con los datos del script.
$rutaBd = getenv('PRESTAMOS_BD') ?: 'datos/prestamos.sqlite';
define('BD_FICHERO', preg_match('~^([a-zA-Z]:)?[\\\\/]~', $rutaBd) === 1 ? $rutaBd : __DIR__ . '/' . $rutaBd);
define('BD_SCRIPT', __DIR__ . '/datos/prestamos.sql');

// duración de los tokens (2 horas)
define('TOKEN_SEGUNDOS', 2 * 60 * 60);

// tamaño de página por defecto y máximo
define('POR_PAGINA', 10);
define('POR_PAGINA_MAX', 50);

// TODO: el día de hoy (PRESTAMOS_HOY=aaaa-mm-dd lo fija para que las pruebas no dependan del día), antelación máxima y franjas
