<?php
/*
 * config.php — Configuración de la aplicación
 *  Los datos de conexión con la base de datos y las reglas fijas, en un único sitio.
 */
// datos de conexión: DB_HOST, DB_PUERTO, DB_NOMBRE, DB_USUARIO, DB_CLAVE (usuario de biblioteca.sql)
const DB_HOST = 'localhost';
// el puerto se puede cambiar con la variable de entorno DB_PUERTO (por ejemplo, para probar con otro servidor);
// si no existe, se usa el 3306 de siempre
define('DB_PUERTO', getenv('DB_PUERTO') ?: '3306');
const DB_NOMBRE = 'biblioteca';
const DB_USUARIO = 'bibliotecario';
const DB_CLAVE = 'secreto';

// reglas de validación: máximo de ejemplares y primer año posible
const EJEMPLARES_MAX = 20;
const ANIO_MIN = 1450;

// días que dura un préstamo (después se considera retrasado)
const DIAS_PRESTAMO = 15;
