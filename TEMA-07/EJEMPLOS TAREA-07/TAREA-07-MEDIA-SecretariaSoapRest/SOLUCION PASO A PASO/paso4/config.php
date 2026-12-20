<?php
/*
 * config.php — Configuración de la aplicación: base de datos, servicio y cliente
 */

// datos de conexión a la base de datos t07_secretaria
// Si tu servidor usa otro puerto (en algunos XAMPP es 3307), cámbialo aquí.
define('DB_HOST', getenv('DB_HOST') ?: 'localhost');
define('DB_PUERTO', getenv('DB_PUERTO') ?: '3306');
define('DB_NOMBRE', 't07_secretaria');
define('DB_USUARIO', 'gestor');
define('DB_CLAVE', 'secreto');

// el servicio: minutos que vale un token
define('TOKEN_MINUTOS', 60);

// el servicio SOAP: dónde está el WSDL
define('RUTA_WSDL', __DIR__ . '/notas.wsdl');

// TODO: el cliente: dirección de los servicios y modo local (sin red) para probar con php -S

// TODO: el cliente: servicio que se usa por defecto ('soap' o 'rest')
