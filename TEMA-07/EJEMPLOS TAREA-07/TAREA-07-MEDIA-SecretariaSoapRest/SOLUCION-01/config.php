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

// el cliente: dirección de los servicios y modo local (sin red) para probar con php -S
// Dirección donde están publicados los servicios (sin la barra final): http://localhost:8000 con php -S, o
// http://localhost/secretaria/public si copias la carpeta a htdocs.
define('URL_SERVICIO', getenv('URL_SERVICIO') ?: 'http://localhost:8000');
// SERVICIO_LOCAL=1: el cliente llama a los servicios dentro del mismo proceso, sin HTTP (ver README: php -S
// atiende una petición cada vez y una página que llama a un servicio de su propio servidor se quedaría esperando).
define('SERVICIO_LOCAL', getenv('SERVICIO_LOCAL') === '1');
define('EVALUACIONES', [1 => '1ª evaluación', 2 => '2ª evaluación', 3 => '3ª evaluación']);

// el cliente: servicio que se usa por defecto ('soap' o 'rest')
define('CLIENTE_SERVICIO', getenv('CLIENTE_SERVICIO') === 'rest' ? 'rest' : 'soap');
