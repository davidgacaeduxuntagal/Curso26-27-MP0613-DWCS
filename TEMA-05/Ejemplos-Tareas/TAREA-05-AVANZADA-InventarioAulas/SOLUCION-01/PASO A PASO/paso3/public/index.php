<?php
/*
 * >>> PASO 3 de 6: listado de equipos con Blade (forelse, if) y filtro por aula <<<
 *
 * public/index.php: página de inicio. No muestra nada: si la tabla tiene equipos va al listado y, si está
 * vacía, a la instalación (para crear los datos de prueba).
 */
require __DIR__ . '/../arranque.php';

use Clases\Equipo;

// ¿hay equipos? -> equipos.php; si no -> instalacion.php
irA((new Equipo())->hayEquipos() ? 'equipos.php' : 'instalacion.php');
