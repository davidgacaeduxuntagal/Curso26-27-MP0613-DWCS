<?php
// detalle.php — Ficha de un producto: detalle.php?id=N
require_once 'conexion.php';

// Si no llega un id válido volvemos al listado (¡y terminamos!: irA() hace exit)
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if (!$id) {
    irA('listado.php');
}

try {
    $stmt = $conProyecto->prepare('SELECT p.*, f.nombre AS nombre_familia
                                   FROM productos p INNER JOIN familias f ON p.familia = f.cod
                                   WHERE p.id = :i');
    $stmt->execute([':i' => $id]);
    $producto = $stmt->fetch();        // no hace falta while: devuelve una fila como mucho
} catch (PDOException $ex) {
    error_log($ex->getMessage());
    die('Error al recuperar el producto.');
}

// Por si alguien cambia a mano la URL con un id que no existe
if ($producto === false) {
    irA('listado.php?msg=noexiste');
}

// Ya podemos liberar los recursos: tenemos los datos en $producto
$stmt = null;
$conProyecto = null;

$titulo = 'Detalle del producto';
require 'cabecera.php';
?>
    <div class="card text-white bg-info mt-5 mx-auto" style="max-width: 58rem;">
        <div class="card-header text-center fw-bold"><?= e($producto->nombre) ?></div>
        <div class="card-body" style="font-size: 1.1em">
            <h5 class="card-title text-center">Código: <?= e($producto->id) ?></h5>
            <p class="card-text"><b>Nombre:</b> <?= e($producto->nombre) ?></p>
            <p class="card-text"><b>Nombre corto:</b> <?= e($producto->nombre_corto) ?></p>
            <p class="card-text"><b>Familia:</b> <?= e($producto->nombre_familia) ?> (<?= e($producto->familia) ?>)</p>
            <p class="card-text"><b>PVP:</b> <?= number_format((float) $producto->pvp, 2, ',', '.') ?> €</p>
            <p class="card-text"><b>Descripción:</b><br><?= nl2br(e($producto->descripcion)) ?></p>
        </div>
    </div>
    <div class="container mt-5 text-center">
        <a href="listado.php" class="btn btn-info">Volver</a>
    </div>
</div>
</body>
</html>
