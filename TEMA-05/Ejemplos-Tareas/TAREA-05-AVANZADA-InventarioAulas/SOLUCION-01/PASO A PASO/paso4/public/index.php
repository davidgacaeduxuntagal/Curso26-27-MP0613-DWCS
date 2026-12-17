<?php
/*
 * >>> PASO 4 de 6: datos de prueba con Faker y baja de un equipo por POST <<<
 *
 * public/index.php: página de inicio. No muestra nada: si la tabla tiene equipos va al listado y, si está
 * vacía, a la instalación (para crear los datos de prueba).
 */
require __DIR__ . '/../arranque.php';

use Clases\Equipo;

// ¿hay equipos? -> equipos.php; si no -> instalacion.php
irA((new Equipo())->hayEquipos() ? 'equipos.php' : 'instalacion.php');
