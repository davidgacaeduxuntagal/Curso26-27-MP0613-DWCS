<?php
/*
 * config.php — Configuración del catálogo de la biblioteca.
 */
// la base de datos SQLite (otra ruta con la variable de entorno BIBLIOTECA_BD) y el SQL que la crea la primera vez
define('RUTA_BD', getenv('BIBLIOTECA_BD') ?: __DIR__ . '/datos/biblioteca.sqlite');
const SQL_INICIAL = __DIR__ . '/datos/biblioteca.sql';

// los géneros del desplegable, cuántos libros se ven de cada vez y la longitud máxima de la búsqueda
const GENEROS = ['Literatura gallega', 'Literatura castellana', 'Juvenil', 'Informática'];
const POR_PAGINA = 10;
const MAX_Q = 50;

// la página más alta que se acepta en ?pagina= (100 × 10 = 1000 libros: de sobra)
const MAX_PAGINA = 100;
