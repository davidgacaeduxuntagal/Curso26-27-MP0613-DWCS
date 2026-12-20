<?php
/* familias.php — Listado de familias (solo usuarios validados). */
declare(strict_types=1);
$blade = require __DIR__ . '/../arranque.php';

use Clases\Familia;

$usuario = exigirLogin();
$titulo = 'Familias';
$encabezado = 'Listado de familias';
$familias = (new Familia())->recuperarFamilias();
echo $blade->run('vistaFamilias', compact('titulo', 'encabezado', 'usuario', 'familias'));
