<?php
/*
 * >>> PASO 2 de 4: catálogo en config.php, e(), session_start(), mensajes flash y cabecera común <<<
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

// TODO: la cesta de la sesión (vacía si todavía no se ha añadido nada) y sus totales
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
    <!-- TODO: si la cesta está vacía, decirlo; si no, una fila por línea de la cesta -->
                <!-- TODO: columna para cambiar la cantidad o quitar -->
                    <!-- TODO: formulario de la línea: id oculto, nueva cantidad y botones Cambiar y Quitar -->
        <!-- TODO: total con el IVA incluido desglosado: base imponible e IVA -->
        <!-- TODO: botones para vaciar la cesta y confirmar el pedido (por POST: cambian datos) -->
    <p><a href="index.php">Seguir comprando</a></p>
</main>
</body>
</html>
