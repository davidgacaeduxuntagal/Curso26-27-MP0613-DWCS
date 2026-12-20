<?php
/*
 * config.php — Configuración de la aplicación
 *  Los datos de conexión con la base de datos y las reglas fijas, en un único sitio.
 */
// datos de conexión: DB_HOST, DB_PUERTO, DB_NOMBRE, DB_USUARIO, DB_CLAVE (usuario de duelo.sql)
const DB_HOST = 'localhost';
// el puerto se puede cambiar con la variable de entorno DB_PUERTO (por ejemplo, para probar con otro servidor);
// si no existe, se usa el 3306 de siempre
define('DB_PUERTO', getenv('DB_PUERTO') ?: '3306');
const DB_NOMBRE = 'duelo';
const DB_USUARIO = 'arbitro';
const DB_CLAVE = 'secreto';

// CLAVE_SERVIDOR: con ella se calcula la clave que identifica a cada jugador de cada partida (no hay sesiones)
const CLAVE_SERVIDOR = 'cambia-esta-clave-en-tu-servidor';

// PUNTOS_PARA_GANAR: gana la partida quien antes gane tantas rondas
const PUNTOS_PARA_GANAR = 3;

// REFRESCO: cada cuántos segundos se recarga sola la página de quien espera al otro
const REFRESCO = 3;
