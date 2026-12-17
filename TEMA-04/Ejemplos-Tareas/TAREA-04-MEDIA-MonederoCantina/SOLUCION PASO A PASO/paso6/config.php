<?php
/*
 * config.php — Configuración de la aplicación
 *  Los datos de conexión con la base de datos y las reglas fijas del monedero, en un único sitio.
 */
// datos de conexión: DB_HOST, DB_PUERTO, DB_NOMBRE, DB_USUARIO, DB_CLAVE (usuario de cantina.sql)
// Datos de conexión. Si tu servidor usa otro puerto (en algunos XAMPP es 3307), cámbialo aquí.
define('DB_HOST', getenv('DB_HOST') ?: 'localhost');
define('DB_PUERTO', getenv('DB_PUERTO') ?: '3306');
define('DB_NOMBRE', 'cantina');
define('DB_USUARIO', 'gestor');
define('DB_CLAVE', 'secreto');

// número de movimientos que se ven en la ficha del alumno
const MOVIMIENTOS_FICHA = 10;

// reglas del monedero: importe mínimo y máximo de una recarga y unidades máximas por compra
const RECARGA_MIN = 1;
const RECARGA_MAX = 50;
const CANTIDAD_MAX = 5;
