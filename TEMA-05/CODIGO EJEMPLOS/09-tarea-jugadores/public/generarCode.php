<?php
/* generarCode.php — Genera un EAN-13 válido que no exista aún, lo guarda en la sesión y vuelve al formulario. */
declare(strict_types=1);
require __DIR__ . '/../arranque.php';

use Clases\Jugadores;
use Faker\Factory;

$faker = Factory::create();
$jugadores = new Jugadores();
do {
    $codigo = $faker->ean13();
} while ($jugadores->existeBarcode($codigo));

$_SESSION['codigo'] = $codigo;
// conservamos lo que ya se había escrito en el formulario
$_SESSION['form'] = array_map(fn($v) => is_string($v) ? $v : '', array_intersect_key($_GET, array_flip(['nombre', 'apellidos', 'dorsal', 'posicion'])));
redirigir('fcrear.php');
