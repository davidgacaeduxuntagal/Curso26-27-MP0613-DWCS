<?php
/*
 * productos.php — Controlador: pide los datos al modelo (Clases\Producto) y se los pasa a la vista
 * views/vistaProductos.blade.php. Aquí no hay ni una etiqueta HTML.
 */
declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';    // autoload de Composer: nuestras clases y las librerías

use Clases\Producto;
use eftec\bladeone\BladeOne;

$views = __DIR__ . '/../views';     // plantillas
$cache = __DIR__ . '/../cache';     // plantillas ya compiladas a PHP (el servidor web necesita escribir aquí)
$blade = new BladeOne($views, $cache, BladeOne::MODE_AUTO);

$titulo = 'Productos';
$encabezado = 'Listado de productos';
$productos = (new Producto())->recuperarProductos();

// compact('a', 'b') crea ['a' => $a, 'b' => $b]: las variables que verá la vista
echo $blade->run('vistaProductos', compact('titulo', 'encabezado', 'productos'));
