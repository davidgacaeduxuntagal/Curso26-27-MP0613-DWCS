<?php
/*
 * config.php: datos de conexión con la base de datos t06_incidencias (la crea incidencias.sql).
 */
// constantes DB_HOST, DB_PUERTO, DB_NOMBRE, DB_USUARIO y DB_CLAVE
// Datos de conexión. Si tu servidor usa otro puerto (en algunos XAMPP es 3307), cámbialo aquí.
define('DB_HOST', getenv('DB_HOST') ?: 'localhost');
define('DB_PUERTO', getenv('DB_PUERTO') ?: '3306');
define('DB_NOMBRE', 't06_incidencias');
define('DB_USUARIO', 'gestor');
define('DB_CLAVE', 'secreto');
