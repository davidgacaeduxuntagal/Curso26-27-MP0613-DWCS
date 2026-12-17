<?php
/*
 * src/config.php — Constantes de la API de horarios del bus urbano
 */
declare(strict_types=1);

// fichero con los datos abiertos (líneas, paradas y salidas) y zona horaria
const FICHERO_DATOS = __DIR__ . '/../datos/horarios.json';
const ZONA_HORARIA = 'Europe/Madrid';

// TODO: métodos que admite la API (todas las rutas son de solo lectura)
const METODOS = ['GET'];

// tipos de día y límites de la consulta de próximos autobuses
const TIPOS_DIA = ['laborable', 'sabado', 'festivo'];
const LIMITE_POR_DEFECTO = 5;
const LIMITE_MAXIMO = 20;

// TODO: segundos que se pueden guardar las respuestas en caché (Cache-Control: max-age)
