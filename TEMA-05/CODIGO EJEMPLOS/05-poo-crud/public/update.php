<?php
/* update.php — Modificar un producto (solo usuarios validados). */
declare(strict_types=1);
require __DIR__ . '/../comun.php';
require __DIR__ . '/../formulario-producto.php';

if (usuarioActual() === null) {
    redirigir('login.php');
}
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    redirigir('listado.php');
}
$producto = new Producto();
$producto->setId($id);
$actual = $producto->read();
if ($actual === null) {
    flash('El producto no existe.');
    redirigir('listado.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    comprobarCsrf();
    $d = datosFormulario();
    $errores = erroresProducto($d, $producto);       // existeNombreCorto() excluye este mismo producto
    if ($errores !== []) {
        $_SESSION['errores'] = $errores;
        $_SESSION['form'] = $d;
        redirigir("update.php?id=$id");               // hay que volver a mandar el id
    }
    rellenarProducto($producto, $d);
    $producto->update();
    flash('Producto modificado correctamente');
    redirigir('listado.php');
}

$errores = $_SESSION['errores'] ?? [];
$d = $_SESSION['form'] ?? (array) $actual;          // la primera vez, los datos de la base de datos
unset($_SESSION['errores'], $_SESSION['form']);
$familias = (new Familia())->recuperarFamilias();
$titulo = 'Modificar producto';
$boton = 'Modificar';
require __DIR__ . '/../vista-formulario.php';
