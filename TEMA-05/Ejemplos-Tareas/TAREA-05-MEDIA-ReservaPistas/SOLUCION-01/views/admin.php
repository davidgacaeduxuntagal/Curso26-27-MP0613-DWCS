<?php
/*
 * views/admin.php: administración de un día. Variables: $titulo, $fecha, $dias, $aviso, $reservas (Reserva[]),
 * $resumen (por pista: pista, reservas, importe) y $total (y $usuario, $csrf, $flash).
 */
?>
<?php require __DIR__ . '/parciales/cabecera.php'; ?>
<!-- título con el día, selector de día (que vuelve a admin.php) y aviso si el día no era válido -->
<h2><?= e($titulo) ?></h2>
<?php $pagina = 'admin.php'; require __DIR__ . '/parciales/dias.php'; ?>
<?php if ($aviso !== ''): ?>
    <p class="mensaje aviso"><?= e($aviso) ?></p>
<?php endif; ?>
<h3>Resumen por pista</h3>
<table class="lista">
    <thead>
    <tr><th>Pista</th><th>Reservas</th><th>Importe</th></tr>
    </thead>
    <!-- una fila por pista y, al pie, el total recaudado previsto -->
    <tbody>
    <?php foreach ($resumen as $fila): ?>
        <tr>
            <td><?= e($fila['pista']) ?></td>
            <td class="num"><?= $fila['reservas'] ?></td>
            <td class="num"><?= euros($fila['importe']) ?></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
    <tfoot>
    <tr><th>Total recaudado previsto</th><th class="num"><?= count($reservas) ?></th><th class="num"><?= euros($total) ?></th></tr>
    </tfoot>
</table>
<h3>Reservas del día</h3>
<!-- lista de las reservas (hora, pista, vecino y precio) o "no hay reservas" -->
<?php if ($reservas === []): ?>
    <p class="nota">No hay reservas este día.</p>
<?php else: ?>
    <table class="lista">
        <thead>
        <tr><th>Hora</th><th>Pista</th><th>Vecino/a</th><th>Precio</th></tr>
        </thead>
        <tbody>
        <?php foreach ($reservas as $reserva): ?>
            <tr>
                <td><?= e($reserva->franja()) ?></td>
                <td><?= e($reserva->nombrePista) ?></td>
                <td><?= e($reserva->nombreUsuario) ?></td>
                <td class="num"><?= euros($reserva->precio) ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>
<p><a href="index.php?fecha=<?= e($fecha) ?>">Ver el cuadrante de este día</a> (desde él puedes cancelar cualquier reserva).</p>
<?php require __DIR__ . '/parciales/pie.php'; ?>
