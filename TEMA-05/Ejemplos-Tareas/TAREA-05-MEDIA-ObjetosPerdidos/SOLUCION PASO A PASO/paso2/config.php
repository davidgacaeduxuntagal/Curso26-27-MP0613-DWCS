<?php
/*
 * config.php: datos de conexión con la base de datos "perdidos" (usuario creado por perdidos.sql).
 */
// datos de conexión. Si tu servidor usa otro puerto (en algunos XAMPP es 3307), cámbialo aquí.
define('DB_HOST', getenv('DB_HOST') ?: 'localhost');
define('DB_PUERTO', getenv('DB_PUERTO') ?: '3306');
define('DB_NOMBRE', 'perdidos');
define('DB_USUARIO', 'gestor');
define('DB_CLAVE', 'secreto');
