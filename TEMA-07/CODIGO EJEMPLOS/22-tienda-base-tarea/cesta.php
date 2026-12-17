<?php
/*
 * cesta.php — Resumen de la cesta: nombre y precio de cada producto añadido y el total.
 */
declare(strict_types=1);
session_start();
require_once __DIR__ . '/conexion.php';
exigirLogin();

// Recorremos los id guardados en la sesión y pedimos a la base de datos el nombre y el precio
$listado = [];
$total = 0.0;
foreach (array_keys($_SESSION['cesta'] ?? []) as $id) {
    $producto = consultarProducto($id);
    if ($producto !== null) {                    // por si lo han borrado mientras tanto
        $listado[] = $producto;
        $total += (float) $producto->pvp;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <?php require __DIR__ . '/cabeza-html.php'; ?>
    <title>Cesta</title>
</head>
<body class="bg-secondary">
<?php require __DIR__ . '/cabecera.php'; ?>
<h4 class="container text-center mt-2 fw-bold text-white">Comprar productos</h4>
<div class="container mt-3">
    <div class="card text-white bg-success mb-3 mx-auto" style="max-width: 40rem">
        <div class="card-body">
            <h5 class="card-title"><i class="fa-solid fa-cart-shopping me-2"></i>Carrito</h5>
            <?php if ($listado === []): ?>
                <p class="card-text">Carrito vacío</p>
            <?php else: ?>
                <ul>
                    <?php foreach ($listado as $p): ?>
                        <li><?= e($p->nombre) ?>, PVP <?= e(number_format((float) $p->pvp, 2, ',', '.')) ?> €</li>
                    <?php endforeach; ?>
                </ul>
                <hr>
                <p class="card-text"><b>Total:</b> <?= e(number_format($total, 2, ',', '.')) ?> €</p>
            <?php endif; ?>
            <a href="listado.php" class="btn btn-primary me-2">Volver</a>
            <?php if ($listado !== []): ?>
                <form action="pagar.php" method="post" class="d-inline">
                    <button class="btn btn-danger">Pagar</button>
                </form>
            <?php endif; ?>
        </div>
    </div>
</div>
</body>
</html>
