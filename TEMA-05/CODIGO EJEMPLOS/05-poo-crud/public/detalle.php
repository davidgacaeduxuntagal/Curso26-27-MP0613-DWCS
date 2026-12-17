<?php
/* detalle.php — Todos los datos de un producto (también para invitados). */
declare(strict_types=1);
require __DIR__ . '/../comun.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);    // null si no está, false si no es un entero
if (!$id) {
    redirigir('listado.php');
}
$producto = new Producto();
$producto->setId($id);
$datos = $producto->read();
if ($datos === null) {
    flash('El producto no existe.');
    redirigir('listado.php');
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <?php require __DIR__ . '/../cabeza-html.php'; ?>
    <title>Detalle</title>
</head>
<body style="background: #4dd0e1">
<?php require __DIR__ . '/../cabecera.php'; ?>
<h3 class="text-center fw-bold">Detalle del producto</h3>
<div class="container mt-3">
    <div class="card text-white bg-info mt-3 mx-auto" style="max-width: 58rem;">
        <div class="card-header text-center fw-bold"><?= e($datos->nombre) ?></div>
        <div class="card-body fs-5">
            <h5 class="card-title text-center">Código: <?= e($datos->id) ?></h5>
            <p class="card-text"><b>Nombre:</b> <?= e($datos->nombre) ?></p>
            <p class="card-text"><b>Nombre corto:</b> <?= e($datos->nombre_corto) ?></p>
            <p class="card-text"><b>Código familia:</b> <?= e($datos->familia) ?></p>
            <p class="card-text"><b>PVP (€):</b> <?= e(number_format((float) $datos->pvp, 2, ',', '.')) ?></p>
            <p class="card-text"><b>Descripción:</b> <?= nl2br(e($datos->descripcion)) ?></p>
        </div>
    </div>
    <div class="mt-4 text-center"><a href="listado.php" class="btn btn-success">Volver</a></div>
</div>
</body>
</html>
