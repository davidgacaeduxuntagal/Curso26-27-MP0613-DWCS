<?php
/*
 * >>> PASO 3 de 4: añadir a la cesta (validar el id y la cantidad, sumarla en la sesión, PRG), resumen de la cesta con total e IVA <<<
 *
 * TAREA-05 BÁSICA: Cesta de la compra de la Praza de Abastos
 *  - index.php: catálogo del puesto. Cada producto tiene su propio formulario POST para añadirlo a la cesta.
 *  - La cesta se guarda en la sesión: $_SESSION['cesta'] = [id del producto => cantidad].
 *  - Todo POST termina con una redirección (patrón PRG) y el resultado se cuenta con un mensaje flash.
 */
// tipos estrictos y ficheros comunes: constantes (config.php) y funciones auxiliares (funciones.php)
declare(strict_types=1);
require __DIR__ . '/config.php';
require __DIR__ . '/funciones.php';

// iniciar (o reanudar) la sesión antes de escribir nada en la página
session_start(OPCIONES_SESION);

// si se ha pulsado "Añadir": validar el producto y la cantidad, sumarla a la cesta y redirigir
if (isset($_POST['anadir'])) {
    $id = idProducto($_POST['id'] ?? null);
    if ($id === null) {
        flash('error', 'Ese producto no está en el catálogo.');
    } else {
        $producto = PRODUCTOS[$id];
        $enCesta = $_SESSION['cesta'][$id] ?? 0.0;           // lo que ya había de ese producto
        [$cantidad, $error] = cantidadValida($_POST['cantidad'] ?? null, $producto, $enCesta);
        if ($cantidad === null) {
            flash('error', $error);
        } else {
            $_SESSION['cesta'][$id] = $enCesta + $cantidad;  // si ya estaba en la cesta, se suma
            flash('exito', 'Añadido a la cesta: ' . formatoCantidad($cantidad, $producto['unidad'])
                . " de {$producto['nombre']}.");
        }
    }
    // PRG: después de un POST, siempre una redirección; si se pulsa F5 se repite el GET, no el "Añadir"
    redirigir('index.php');
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Froitería Rosa - Productos</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
<!-- cabecera común: nombre del puesto, menú y mensajes flash -->
<?php require __DIR__ . '/cabecera.php'; ?>
<main>
    <h2>Productos de hoy</h2>
    <p>Elige la cantidad y pulsa <strong>Añadir</strong>. Lo que va por kilos se vende de 0,25 en 0,25 kg.</p>
    <table class="tabla">
        <thead>
        <tr><th>Producto</th><th class="num">Precio</th><th class="num">Máximo</th><th>Cantidad</th></tr>
        </thead>
        <tbody>
        <!-- una fila por producto del catálogo, con su formulario POST (id oculto, cantidad y botón Añadir) -->
        <?php foreach (PRODUCTOS as $id => $producto): ?>
            <tr>
                <td><?= e($producto['nombre']) ?></td>
                <td class="num"><?= formatoEuros($producto['precio']) ?> / <?= e($producto['unidad']) ?></td>
                <td class="num"><?= formatoCantidad($producto['maximo'], $producto['unidad']) ?></td>
                <td>
                    <form method="post" action="index.php" class="en-linea">
                        <input type="hidden" name="id" value="<?= $id ?>">
                        <input type="number" name="cantidad" value="1" aria-label="Cantidad de <?= e($producto['nombre']) ?>"
                               min="<?= PASOS[$producto['unidad']] ?>" step="<?= PASOS[$producto['unidad']] ?>"
                               max="<?= $producto['maximo'] ?>">
                        <?= e($producto['unidad']) ?>
                        <button name="anadir">Añadir</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</main>
</body>
</html>
