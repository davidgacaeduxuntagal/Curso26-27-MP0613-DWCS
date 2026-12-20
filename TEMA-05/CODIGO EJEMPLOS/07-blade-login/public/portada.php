<?php
/* portada.php — Página de inicio para usuarios validados: dos botones, a productos y a familias. */
declare(strict_types=1);
$blade = require __DIR__ . '/../arranque.php';

$usuario = exigirLogin();
$titulo = 'Portada';
$encabezado = 'Acceder a la información';
echo $blade->run('vistaPortada', compact('titulo', 'encabezado', 'usuario'));
