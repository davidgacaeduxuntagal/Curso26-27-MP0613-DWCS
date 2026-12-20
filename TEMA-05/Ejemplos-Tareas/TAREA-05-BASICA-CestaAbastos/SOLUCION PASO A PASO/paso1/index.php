<?php
/*
 * >>> PASO 1 de 4: descomposición del problema (solo TODOs, sin código PHP) <<<
 *
 * TAREA-05 BÁSICA: Cesta de la compra de la Praza de Abastos
 *  - index.php: catálogo del puesto. Cada producto tiene su propio formulario POST para añadirlo a la cesta.
 *  - La cesta se guarda en la sesión: $_SESSION['cesta'] = [id del producto => cantidad].
 *  - Todo POST termina con una redirección (patrón PRG) y el resultado se cuenta con un mensaje flash.
 */
// TODO: tipos estrictos y ficheros comunes: constantes (config.php) y funciones auxiliares (funciones.php)

// TODO: iniciar (o reanudar) la sesión antes de escribir nada en la página

// TODO: si se ha pulsado "Añadir": validar el producto y la cantidad, sumarla a la cesta y redirigir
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
<!-- TODO: cabecera común: nombre del puesto, menú y mensajes flash -->
<main>
    <h2>Productos de hoy</h2>
    <p>Elige la cantidad y pulsa <strong>Añadir</strong>. Lo que va por kilos se vende de 0,25 en 0,25 kg.</p>
    <table class="tabla">
        <thead>
        <tr><th>Producto</th><th class="num">Precio</th><th class="num">Máximo</th><th>Cantidad</th></tr>
        </thead>
        <tbody>
        <!-- TODO: una fila por producto del catálogo, con su formulario POST (id oculto, cantidad y botón Añadir) -->
        </tbody>
    </table>
</main>
</body>
</html>
