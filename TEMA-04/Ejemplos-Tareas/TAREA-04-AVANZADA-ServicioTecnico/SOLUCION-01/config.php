<?php
/*
 * config.php — Configuración de la aplicación
 *  Los datos de conexión con la base de datos y las reglas fijas, en un único sitio.
 */
// datos de conexión: DB_HOST, DB_PUERTO, DB_NOMBRE, DB_USUARIO, DB_CLAVE (usuario de taller.sql)
const DB_HOST = 'localhost';
// el puerto se puede cambiar con la variable de entorno DB_PUERTO (por ejemplo, para probar con otro servidor);
// si no existe, se usa el 3306 de siempre
define('DB_PUERTO', getenv('DB_PUERTO') ?: '3306');
const DB_NOMBRE = 'taller';
const DB_USUARIO = 'tecnico';
const DB_CLAVE = 'secreto';

// reglas del presupuesto: UNIDADES_MAX de cada pieza y MANO_OBRA_MAX (euros)
const UNIDADES_MAX = 5;
const MANO_OBRA_MAX = 500;

// REPOSICION_MAX: cuántas unidades de una pieza pueden entrar de una vez en el almacén
const REPOSICION_MAX = 50;
