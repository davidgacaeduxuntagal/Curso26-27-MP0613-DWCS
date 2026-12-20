<?php
/* index.php — Si la tabla está vacía, a la instalación de datos de ejemplo; si no, al listado. */
declare(strict_types=1);
require __DIR__ . '/../arranque.php';

use Clases\Jugadores;

redirigir((new Jugadores())->tieneDatos() ? 'jugadores.php' : 'instalacion.php');
