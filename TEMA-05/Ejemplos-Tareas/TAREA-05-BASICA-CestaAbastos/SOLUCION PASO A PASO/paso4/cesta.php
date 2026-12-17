<?php
/*
 * >>> PASO 4 de 4 (ÚLTIMO): SOLUCIÓN COMPLETA <<<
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

// si llega una acción por POST: hacerla, dejar un mensaje flash y redirigir (PRG)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $accion = $_POST['accion'] ?? '';
    $id = idProducto($_POST['id'] ?? null);

    // cambiar y quitar necesitan un producto que esté en la cesta (el id oculto se puede manipular)
    if (in_array($accion, ['cambiar', 'quitar'], true) && ($id === null || !isset($_SESSION['cesta'][$id]))) {
        flash('error', 'Ese producto no está en la cesta.');
        redirigir('cesta.php');
    }

    switch ($accion) {
        // cambiar la cantidad de una línea (se valida igual que al añadir, pero sustituye a la anterior)
        case 'cambiar':
            [$cantidad, $error] = cantidadValida($_POST['cantidad'] ?? null, PRODUCTOS[$id]);
            if ($cantidad === null) {
                flash('error', $error);
            } else {
                $_SESSION['cesta'][$id] = $cantidad;
                flash('exito', PRODUCTOS[$id]['nombre'] . ': ahora llevas '
                    . formatoCantidad($cantidad, PRODUCTOS[$id]['unidad']) . '.');
            }
            break;
        // quitar una línea de la cesta
        case 'quitar':
            unset($_SESSION['cesta'][$id]);
            flash('exito', PRODUCTOS[$id]['nombre'] . ' ya no está en la cesta.');
            break;
        // vaciar la cesta
        case 'vaciar':
            $_SESSION['cesta'] = [];
            flash('aviso', 'Has vaciado la cesta.');
            break;
        // confirmar el pedido: siguiente número de pedido (contador en la sesión) y vaciar la cesta
        case 'confirmar':
            if (empty($_SESSION['cesta'])) {
                flash('error', 'La cesta está vacía: añade algún producto antes de confirmar el pedido.');
            } else {
                $_SESSION['pedidos'] = ($_SESSION['pedidos'] ?? 0) + 1;
                flash('exito', "Pedido nº {$_SESSION['pedidos']} confirmado: " . formatoEuros(totalCesta($_SESSION['cesta']))
                    . '. Pasa a recogerlo por el puesto.');
                $_SESSION['cesta'] = [];
            }
            break;
        default:
            flash('error', 'Acción no válida.');        // accion vacía, inventada o accion[]=...
    }
    redirigir('cesta.php');
}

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
                <!-- columna para cambiar la cantidad o quitar -->
                <th>Cambiar o quitar</th>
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
                    <!-- formulario de la línea: id oculto, nueva cantidad y botones Cambiar y Quitar -->
                    <td>
                        <form method="post" action="cesta.php" class="en-linea">
                            <input type="hidden" name="id" value="<?= $id ?>">
                            <input type="number" name="cantidad" value="<?= $cantidad ?>" aria-label="Nueva cantidad de <?= e($producto['nombre']) ?>"
                                   min="<?= PASOS[$producto['unidad']] ?>" step="<?= PASOS[$producto['unidad']] ?>"
                                   max="<?= $producto['maximo'] ?>">
                            <button name="accion" value="cambiar">Cambiar</button>
                            <button name="accion" value="quitar" class="secundario">Quitar</button>
                        </form>
                    </td>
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

        <!-- botones para vaciar la cesta y confirmar el pedido (por POST: cambian datos) -->
        <div class="acciones">
            <form method="post" action="cesta.php">
                <button name="accion" value="vaciar" class="secundario">Vaciar la cesta</button>
            </form>
            <form method="post" action="cesta.php">
                <button name="accion" value="confirmar">Confirmar pedido</button>
            </form>
        </div>
    <?php endif; ?>
    <p><a href="index.php">Seguir comprando</a></p>
</main>
</body>
</html>
