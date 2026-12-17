<?php
/*
 * pagar.php — Fin de la compra (simulado): vacía la cesta y ofrece hacer otra compra.
 * Se llega por POST desde cesta.php; tras procesar se redirige a sí misma por GET (PRG).
 */
declare(strict_types=1);
session_start();
require_once __DIR__ . '/conexion.php';
exigirLogin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $_SESSION['ultimo_pedido'] = unidadesCesta();   // aquí iría el pago y el registro del pedido
    unset($_SESSION['cesta']);
    redirigir('pagar.php');
}
$unidades = $_SESSION['ultimo_pedido'] ?? null;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <?php require __DIR__ . '/cabeza-html.php'; ?>
    <title>Pedido realizado</title>
</head>
<body class="bg-secondary">
<?php require __DIR__ . '/cabecera.php'; ?>
<h4 class="container text-center mt-2 fw-bold text-white">Tienda online</h4>
<div class="container text-white">
    <?php if ($unidades === null): ?>
        <p class="fw-bold">No hay ningún pedido pendiente.</p>
    <?php else: ?>
        <p class="fw-bold">Pedido realizado correctamente (<?= e($unidades) ?> productos).</p>
    <?php endif; ?>
    <a href="listado.php" class="btn btn-info mt-3">Hacer otra compra</a>
</div>
</body>
</html>
