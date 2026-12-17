<?php
/* productos.php — Listado de productos (solo usuarios validados). */
declare(strict_types=1);
$blade = require __DIR__ . '/../arranque.php';

use Clases\Producto;

$usuario = exigirLogin();
$titulo = 'Productos';
$encabezado = 'Listado de productos';
$productos = (new Producto())->recuperarProductos();
echo $blade->run('vistaProductos', compact('titulo', 'encabezado', 'usuario', 'productos'));
