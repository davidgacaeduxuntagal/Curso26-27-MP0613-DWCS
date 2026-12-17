<?php
/*
 * config.php — Configuración de la aplicación
 *  Los datos de conexión con la base de datos y las reglas fijas, en un único sitio.
 */
// datos de conexión: DB_HOST, DB_PUERTO, DB_NOMBRE, DB_USUARIO y DB_CLAVE (el usuario gestor de comics.sql)
// Datos de conexión. Si tu servidor usa otro puerto (en algunos XAMPP es 3307), cámbialo aquí.
define('DB_HOST', getenv('DB_HOST') ?: 'localhost');
define('DB_PUERTO', getenv('DB_PUERTO') ?: '3306');
define('DB_NOMBRE', 'comics');
define('DB_USUARIO', 'gestor');
define('DB_CLAVE', 'secreto');

// órdenes que se pueden elegir en el listado: clave que viaja en la URL => texto del desplegable
const ORDENES = [
    'titulo' => 'Título',
    'anio' => 'Año',
    'precio' => 'Precio',
];

// reglas de validación del formulario
const NUMERO_MAX = 9999;
const ANIO_MIN = 1900;
const PRECIO_MAX = 9999.99;            // DECIMAL(6,2): como mucho 4 cifras enteras y 2 decimales
