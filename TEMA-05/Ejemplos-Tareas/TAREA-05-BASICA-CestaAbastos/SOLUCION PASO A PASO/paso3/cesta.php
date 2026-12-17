<?php
/*
 * >>> PASO 3 de 4: añadir a la cesta (validar el id y la cantidad, sumarla en la sesión, PRG), resumen de la cesta con total e IVA <<<
 *
 * TAREA-05 BÁSICA: Cesta de la compra de la Praza de Abastos
 *  - cesta.php: resumen de la cesta guardada en $_SESSION['cesta'] (producto, cantidad, precio, subtotal, total
 *    e IVA incluido) y las acciones que la cambian: cambiar la cantidad, quitar, vaciar y confirmar el pedido.
 *  - Todas las acciones llegan por POST (campo "accion") y terminan con una redirección (PRG) y un mensaje flash.
 *  - El número del último pedido confirmado se guarda en $_SESSION['pedidos'] (empieza en 1).
 */
// tipos estrictos y ficheros comunes: constantes (config.php) y funciones auxiliares (funciones.php)
declare(strict_types=1);
require __DIR__ . '/config.php';
require __DIR__ . '/funciones.php';

// iniciar (o reanudar) la sesión antes de escribir nada en la página
session_start(OPCIONES_SESION);

// TODO: si llega una acción por POST: hacerla, dejar un mensaje flash y redirigir (PRG)
    // TODO: cambiar y quitar necesitan un producto que esté en la cesta (el id oculto se puede manipular)
        // TODO: cambiar la cantidad de una línea (se valida igual que al añadir, pero sustituye a la anterior)
        // TODO: quitar una línea de la cesta
        // TODO: vaciar la cesta
        // TODO: confirmar el pedido: siguiente número de pedido (contador en la sesión) y vaciar la cesta

// la cesta de la sesión (vacía si todavía no se ha añadido nada) y sus totales
$cesta = $_SESSION['cesta'] ?? [];
$total = totalCesta($cesta);
$iva = cuotaIva($total);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Froitería Rosa - Tu cesta</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
<!-- cabecera común: nombre del puesto, menú y mensajes flash -->
<?php require __DIR__ . '/cabecera.php'; ?>
<main>
    <h2>Tu cesta</h2>
    <!-- si la cesta está vacía, decirlo; si no, una fila por línea de la cesta -->
    <?php if (!$cesta): ?>
        <p class="vacia">La cesta está vacía.</p>
    <?php else: ?>
        <table class="tabla">
            <thead>
            <tr>
                <th>Producto</th><th class="num">Cantidad</th><th class="num">Precio</th><th class="num">Subtotal</th>
                <!-- TODO: columna para cambiar la cantidad o quitar -->
            </tr>
            </thead>
            <tbody>
            <?php foreach ($cesta as $id => $cantidad): ?>
                <?php $producto = PRODUCTOS[$id]; ?>
                <tr>
                    <td><?= e($producto['nombre']) ?></td>
                    <td class="num"><?= formatoCantidad($cantidad, $producto['unidad']) ?></td>
                    <td class="num"><?= formatoEuros($producto['precio']) ?> / <?= e($producto['unidad']) ?></td>
                    <td class="num"><?= formatoEuros(subtotal($id, $cantidad)) ?></td>
                    <!-- TODO: formulario de la línea: id oculto, nueva cantidad y botones Cambiar y Quitar -->
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>

        <!-- total con el IVA incluido desglosado: base imponible e IVA -->
        <table class="totales">
            <tr><th>Total (IVA incluido)</th><td class="num"><strong><?= formatoEuros($total) ?></strong></td></tr>
            <tr><th>Base imponible</th><td class="num"><?= formatoEuros($total - $iva) ?></td></tr>
            <tr><th>IVA (<?= IVA * 100 ?> %)</th><td class="num"><?= formatoEuros($iva) ?></td></tr>
        </table>

        <!-- TODO: botones para vaciar la cesta y confirmar el pedido (por POST: cambian datos) -->
    <?php endif; ?>
    <p><a href="index.php">Seguir comprando</a></p>
</main>
</body>
</html>
