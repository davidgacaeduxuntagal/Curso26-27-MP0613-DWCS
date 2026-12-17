<?php
/*
 * config.php: datos de conexión con la base de datos "polideportivo" (la crea polideportivo.sql, con el
 * usuario gestor, que solo tiene permisos sobre ella).
 */
// datos de conexión. Si tu servidor usa otro puerto (en algunos XAMPP es 3307), cámbialo aquí
define('DB_HOST', getenv('DB_HOST') ?: 'localhost');
define('DB_PUERTO', getenv('DB_PUERTO') ?: '3306');
define('DB_NOMBRE', 'polideportivo');
define('DB_USUARIO', 'gestor');
define('DB_CLAVE', 'secreto');
