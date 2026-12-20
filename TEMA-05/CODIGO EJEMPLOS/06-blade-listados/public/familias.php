<?php
/* familias.php — Igual que productos.php, con la vista views/vistaFamilias.blade.php. */
declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use Clases\Familia;
use eftec\bladeone\BladeOne;

$blade = new BladeOne(__DIR__ . '/../views', __DIR__ . '/../cache', BladeOne::MODE_AUTO);

$titulo = 'Familias';
$encabezado = 'Listado de familias';
$familias = (new Familia())->recuperarFamilias();

echo $blade->run('vistaFamilias', compact('titulo', 'encabezado', 'familias'));
