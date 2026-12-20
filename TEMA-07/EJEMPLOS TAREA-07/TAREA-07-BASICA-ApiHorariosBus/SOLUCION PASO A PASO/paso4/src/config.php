<?php
/*
 * src/config.php — Constantes de la API de horarios del bus urbano
 */
declare(strict_types=1);

// fichero con los datos abiertos (líneas, paradas y salidas) y zona horaria
const FICHERO_DATOS = __DIR__ . '/../datos/horarios.json';
const ZONA_HORARIA = 'Europe/Madrid';

// métodos que admite la API (todas las rutas son de solo lectura)
const METODOS = ['GET', 'HEAD', 'OPTIONS'];

// tipos de día y límites de la consulta de próximos autobuses
const TIPOS_DIA = ['laborable', 'sabado', 'festivo'];
const LIMITE_POR_DEFECTO = 5;
const LIMITE_MAXIMO = 20;

// segundos que se pueden guardar las respuestas en caché (Cache-Control: max-age)
const CACHE_DATOS = 3600;          // líneas y paradas: cambian muy poco
const CACHE_PROXIMOS = 60;         // próximos autobuses: dependen de la hora
