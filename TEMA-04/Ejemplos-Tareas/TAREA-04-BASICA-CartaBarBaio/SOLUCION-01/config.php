<?php
/*
 * config.php — Datos de conexión con la base de datos barbaio (los crea ../barbaio.sql)
 */
// datos de conexión: DB_HOST, DB_PUERTO, DB_NOMBRE, DB_USUARIO, DB_CLAVE
// Datos de conexión. Si tu servidor usa otro puerto (en algunos XAMPP es 3307), cámbialo aquí.
define('DB_HOST', getenv('DB_HOST') ?: 'localhost');
define('DB_PUERTO', getenv('DB_PUERTO') ?: '3306');
define('DB_NOMBRE', 'barbaio');
define('DB_USUARIO', 'gestor');
define('DB_CLAVE', 'secreto');
