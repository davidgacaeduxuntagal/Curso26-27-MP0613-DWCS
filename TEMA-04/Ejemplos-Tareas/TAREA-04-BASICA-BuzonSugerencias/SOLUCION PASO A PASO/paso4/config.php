<?php
/*
 * config.php — Configuración de la aplicación
 *  Los datos de conexión con la base de datos y las reglas fijas, en un único sitio.
 */
// datos de conexión: DB_HOST, DB_PUERTO, DB_NOMBRE, DB_USUARIO, DB_CLAVE (el usuario que crea buzon.sql)
// Datos de conexión. Si tu servidor usa otro puerto (en algunos XAMPP es 3307), cámbialo aquí.
define('DB_HOST', getenv('DB_HOST') ?: 'localhost');
define('DB_PUERTO', getenv('DB_PUERTO') ?: '3306');
define('DB_NOMBRE', 'buzon');
define('DB_USUARIO', 'gestor');
define('DB_CLAVE', 'secreto');

// cuántas sugerencias se muestran en el listado
const SUGERENCIAS_LISTADO = 10;

// reglas de validación: longitud del texto y del nombre del autor
const TEXTO_MIN = 10;
const TEXTO_MAX = 500;
const AUTOR_MAX = 60;
