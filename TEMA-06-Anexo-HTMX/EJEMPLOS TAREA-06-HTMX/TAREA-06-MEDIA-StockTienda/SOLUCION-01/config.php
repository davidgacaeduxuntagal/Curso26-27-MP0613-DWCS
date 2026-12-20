<?php
/*
 * config.php: datos de conexión con la base de datos t06h_stock (la crea stock.sql) y ajustes de la sesión.
 * Está fuera de public/: el navegador no puede pedirlo.
 */
// constantes de la conexión: DB_HOST, DB_PUERTO, DB_NOMBRE, DB_USUARIO y DB_CLAVE
// Datos de conexión. Si tu servidor usa otro puerto (en algunos XAMPP es 3307), cámbialo aquí.
define('DB_HOST', getenv('DB_HOST') ?: 'localhost');
define('DB_PUERTO', getenv('DB_PUERTO') ?: '3306');
define('DB_NOMBRE', 't06h_stock');
define('DB_USUARIO', 'gestor');
define('DB_CLAVE', 'secreto');

// INACTIVIDAD: segundos sin hacer ninguna petición tras los que la sesión caduca (20 minutos; las pruebas usan menos)
define('INACTIVIDAD', (int) (getenv('STOCK_INACTIVIDAD') ?: 1200));
