<?php
/*
 * >>> PASO 2 de 6: conexión PDO, listado del alumnado y de los productos, ficha del alumno con sus últimos movimientos (solo lectura) <<<
 *
 * TAREA-04 MEDIA: El monedero de la cantina — alumno.php?id=N
 *  Ficha de un alumno: saldo, últimos movimientos y dos formularios POST (Recargar y Comprar) que se envían a
 *  esta misma página. Orden: 1) comprobar el id de la URL; 2) acción del botón pulsado: validar los campos y
 *  llamar a recargar() o comprar() (monedero.php), que hacen la transacción y lanzan excepciones; 3) si ha
 *  ido bien, redirigir (PRG); si no, preparar el mensaje de error; 4) leer los datos y escribir el HTML.
 */
declare(strict_types=1);

// incluir los ficheros de apoyo (conexión, funciones de ayuda y consultas)
require_once __DIR__ . '/conexion.php';
require_once __DIR__ . '/funciones.php';
require_once __DIR__ . '/monedero.php';

// conectar y comprobar el id de la URL: entero >= 1 de un alumno que existe; si no, al listado con un aviso
$pdo = conectar();
$id = idValido($_GET['id'] ?? null);
if ($id === null || alumno($pdo, $id) === null) {
    redirigir('index.php?error=alumno');
}

// TODO: productos para el formulario de compra, valores de los formularios (pegajosos), errores y aviso

// TODO: mensaje después de redirigir (?ok=recarga u ?ok=compra): solo claves de la lista fija

// TODO: acción Recargar (POST): validar el importe (de RECARGA_MIN a RECARGA_MAX, coma decimal, 2 decimales)
        // TODO: recargar (transacción en monedero.php); si va bien, redirigir (PRG); si no, un mensaje claro

// TODO: acción Comprar (POST): validar el producto (uno de la lista) y la cantidad (de 1 a CANTIDAD_MAX)
        // TODO: comprar (transacción con FOR UPDATE); cada excepción propia con su mensaje (las hijas, antes que la madre); si va bien, PRG

// datos que se muestran, leídos DESPUÉS de las acciones (así se ve el saldo real, también tras un error)
$alumno = alumno($pdo, $id);
$movimientos = movimientos($pdo, $id);

// TODO: resumen del monedero (recargado, gastado, lo que más compra) y saldo actual en el mensaje de la operación
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ficha del alumno — Monedero de la cantina</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
<header>
    <h1>Monedero de la cantina</h1>
    <p><a href="index.php">&larr; Volver al listado</a></p>
</header>
<main>
    <!-- nombre, curso y saldo del alumno -->
    <h2><?= e($alumno['nombre']) ?> <small>(<?= e($alumno['curso']) ?>)</small></h2>
    <p class="saldo">Saldo: <strong><?= euros($alumno['saldo']) ?></strong></p>

    <!-- TODO: aviso de que todo ha ido bien -->

    <!-- TODO: resumen: total recargado, total gastado (número de compras) y lo que más compra -->

    <div class="formularios">
        <section class="tarjeta">
            <h3>Recargar</h3>
            <!-- TODO: formulario Recargar (POST a esta página): importe y sus errores -->
        </section>

        <section class="tarjeta">
            <h3>Comprar</h3>
            <!-- TODO: formulario Comprar (POST a esta página): producto (select con precio y unidades o "agotado"), cantidad y errores -->
        </section>
    </div>

    <section>
        <h3>Últimos movimientos</h3>
        <!-- últimos movimientos: fecha, concepto ("Recarga" o "2 × Zumo de naranja") e importe (+ recarga, - compra) -->
        <?php if (!$movimientos): ?>
            <p class="vacio">Todavía no hay movimientos.</p>
        <?php else: ?>
            <table>
                <thead>
                    <tr><th>Fecha</th><th>Concepto</th><th class="num">Importe</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($movimientos as $movimiento): ?>
                        <tr>
                            <td><?= fechaHora($movimiento['fecha']) ?></td>
                            <?php if ($movimiento['tipo'] === 'recarga'): ?>
                                <td>Recarga</td>
                                <td class="num recarga">+<?= euros($movimiento['importe']) ?></td>
                            <?php else: ?>
                                <td><?= $movimiento['cantidad'] ?> × <?= e($movimiento['producto']) ?></td>
                                <td class="num compra">-<?= euros($movimiento['importe']) ?></td>
                            <?php endif; ?>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </section>
</main>
</body>
</html>
