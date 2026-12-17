<?php
/*
 * config.php — Configuración de la aplicación
 *  Los datos de conexión con la base de datos y las reglas fijas, en un único sitio.
 */
// datos de conexión: DB_HOST, DB_PUERTO, DB_NOMBRE, DB_USUARIO, DB_CLAVE (el usuario de notas.sql)
// Si tu servidor usa otro puerto (en algunos XAMPP es 3307), cámbialo aquí.
define('DB_HOST', getenv('DB_HOST') ?: 'localhost');
define('DB_PUERTO', getenv('DB_PUERTO') ?: '3306');
define('DB_NOMBRE', 'notas');
define('DB_USUARIO', 'gestor');
define('DB_CLAVE', 'secreto');

// evaluaciones que se pueden elegir (valor del select => texto) y nota mínima para aprobar
const EVALUACIONES = [
    '1' => '1.ª evaluación',          // ojo: PHP convierte las claves '1', '2' y '3' en enteros
    '2' => '2.ª evaluación',
    '3' => '3.ª evaluación',
    'final' => 'Final (media de las tres)',
];
const NOTA_APROBADO = 5.0;
