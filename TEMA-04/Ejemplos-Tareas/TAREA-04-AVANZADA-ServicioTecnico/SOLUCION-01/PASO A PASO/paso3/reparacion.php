<?php
/*
 * >>> PASO 3 de 7: la ficha de una reparación (solo lectura): sus datos, el presupuesto con el total (subconsulta) y el historial <<<
 *
 * TAREA-04 AVANZADA: Servicio técnico
 *  reparacion.php?id=N — La ficha de una reparación: sus datos, su presupuesto, las operaciones que admite en su
 *  estado (salen de la tabla del autómata) y su historial. Los botones mandan por POST el evento y la versión.
 */
// incluir bd.php, automata.php y plantilla.php
require_once __DIR__ . '/bd.php';
require_once __DIR__ . '/automata.php';
require_once __DIR__ . '/plantilla.php';

// el id llega por GET: si no es el de una reparación, se vuelve al listado
$id = idValido($_GET['id'] ?? null);
$reparacion = $id > 0 ? reparacion($id) : null;
if ($reparacion === null) {
    redirigir('index.php');
}
$aviso = '';
$errores = [];

// TODO: un evento (POST): solo los que puede mandar el navegador, y siempre con la versión de la página; transitar() hace el resto

// las consultas de la ficha: las piezas del presupuesto y el historial
$estado = (int) $reparacion['estado'];
$piezas = piezasDeReparacion($id);
$historial = historial($id);
// TODO: los eventos que admite el estado: las celdas de su fila de la tabla que no son ---

// la página: los datos de la reparación y su estado
cabecera('Reparación n.º ' . $id);
?>
<?php if ($aviso !== ''): ?>
    <p class="aviso"><?= e($aviso) ?></p>
<?php endif; ?>
<dl class="datos">
    <dt>Estado</dt><dd><span class="estado st<?= $estado ?>"><?= e(ESTADOS[$estado]) ?></span></dd>
    <dt>Cliente</dt><dd><?= e($reparacion['cliente']) ?> (<?= e($reparacion['telefono']) ?>)</dd>
    <dt>Equipo</dt><dd><?= e($reparacion['equipo']) ?></dd>
    <dt>Avería</dt><dd><?= e($reparacion['averia']) ?></dd>
    <dt>Entrada</dt><dd><?= e(fecha($reparacion['entrada'])) ?></dd>
</dl>
<?php
?>

<!-- el presupuesto (si lo tiene): diagnóstico, piezas, mano de obra y total -->
<?php if ($reparacion['total'] !== null): ?>
    <h2>Presupuesto</h2>
    <p><?= e($reparacion['diagnostico']) ?></p>
    <table>
        <tr><th>Concepto</th><th>Cantidad</th><th>Precio</th><th>Importe</th></tr>
        <?php foreach ($piezas as $pieza): ?>
            <tr>
                <td><?= e($pieza['nombre']) ?></td>
                <td><?= e($pieza['cantidad']) ?></td>
                <td><?= e(euros($pieza['precio'])) ?></td>
                <td><?= e(euros($pieza['cantidad'] * $pieza['precio'])) ?></td>
            </tr>
        <?php endforeach; ?>
        <tr><td colspan="3">Mano de obra</td><td><?= e(euros($reparacion['mano_obra'])) ?></td></tr>
        <tr><th colspan="3">Total</th><th><?= e(euros($reparacion['total'])) ?></th></tr>
    </table>
<?php endif; ?>

<!-- TODO: las operaciones: un formulario por cada evento que admite el estado (evento y versión viajan con el botón y en un campo oculto) -->
<!-- TODO: Presupuestar: diagnóstico, mano de obra y cuántas unidades de cada pieza del catálogo -->

<!-- el historial: una fila por transición (de qué estado a cuál, con qué evento) -->
<h2>Historial</h2>
<table>
    <tr><th>Fecha</th><th>Evento</th><th>Transición</th><th>Nota</th></tr>
    <?php foreach ($historial as $fila): ?>
        <tr>
            <td><?= e(fecha($fila['fecha'])) ?></td>
            <td><?= e($fila['evento']) ?></td>
            <td><?= e(ESTADOS[$fila['de']]) ?> → <?= e(ESTADOS[$fila['a']]) ?></td>
            <td><?= e($fila['nota']) ?></td>
        </tr>
    <?php endforeach; ?>
</table>
<p><a href="index.php">Volver al listado</a></p>
<?php
pie();
