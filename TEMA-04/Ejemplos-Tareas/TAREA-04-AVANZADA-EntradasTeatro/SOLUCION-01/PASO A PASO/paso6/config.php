<?php
/*
 * config.php — Configuración de la aplicación
 *  Los datos de conexión con la base de datos y las reglas fijas, en un único sitio.
 */
// datos de conexión: DB_HOST, DB_PUERTO, DB_NOMBRE, DB_USUARIO, DB_CLAVE (usuario de teatro.sql)
const DB_HOST = 'localhost';
// el puerto se puede cambiar con la variable de entorno DB_PUERTO (por ejemplo, para probar con otro servidor);
// si no existe, se usa el 3306 de siempre
define('DB_PUERTO', getenv('DB_PUERTO') ?: '3306');
const DB_NOMBRE = 'teatro';
const DB_USUARIO = 'taquilla';
const DB_CLAVE = 'secreto';

// la sala: FILAS y BUTACAS (por fila)
const FILAS = 6;
const BUTACAS = 8;

// MAX_ENTRADAS: cuántas butacas se pueden comprar de una vez
const MAX_ENTRADAS = 6;

// CLAVE_LOCALIZADOR: clave del servidor con la que se firma el localizador de cada compra
const CLAVE_LOCALIZADOR = 'cambia-esta-clave-en-tu-servidor';
