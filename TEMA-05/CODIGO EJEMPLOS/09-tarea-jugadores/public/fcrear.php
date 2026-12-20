<?php
/* fcrear.php — Formulario para crear un jugador (vista vcrear) con los errores y el código de la sesión. */
declare(strict_types=1);
$blade = require __DIR__ . '/../arranque.php';

use Clases\Jugadores;

$datos = [
    'titulo' => 'Nuevo',
    'encabezado' => 'Crear jugador',
    'posiciones' => Jugadores::POSICIONES,
    'errores' => $_SESSION['errores'] ?? [],
    'code' => $_SESSION['codigo'] ?? null,
    'form' => ($_SESSION['form'] ?? []) + ['nombre' => '', 'apellidos' => '', 'dorsal' => '', 'posicion' => ''],
];
unset($_SESSION['errores'], $_SESSION['form']);    // el código se queda hasta que se cree el jugador
echo $blade->run('vcrear', $datos);
