<?php
/*
 * views/mis-reservas.php: las reservas del usuario de hoy en adelante. Variables: $titulo, $reservas (Reserva[])
 * y $total (y $usuario, $csrf, $flash).
 */
?>
<?php require __DIR__ . '/parciales/cabecera.php'; ?>
<?php $volver = 'mis-reservas'; ?>
<h2>Mis reservas</h2>
<!-- si no hay ninguna, decirlo; si hay, una tabla (día, hora, pista, precio y botón Cancelar si no ha empezado) y el total -->
<?php if ($reservas === []): ?>
    <p class="nota">No tienes reservas a partir de hoy. <a href="index.php">Reserva una pista</a>.</p>
<?php else: ?>
    <table class="lista">
        <thead>
        <tr><th>Día</th><th>Hora</th><th>Pista</th><th>Precio</th><th></th></tr>
        </thead>
        <tbody>
        <?php foreach ($reservas as $reserva): ?>
            <tr>
                <td><?= e($reserva->dia()) ?></td>
                <td><?= e($reserva->franja()) ?></td>
                <td><?= e($reserva->nombrePista) ?></td>
                <td class="num"><?= euros($reserva->precio) ?></td>
                <td>
                    <?php if ($reserva->haEmpezado()): ?>
                        <span class="nota">Ya ha empezado</span>
                    <?php else: ?>
                        <?php require __DIR__ . '/parciales/cancelar.php'; ?>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
        <tfoot>
        <tr><th colspan="3"><?= count($reservas) ?> reservas</th><th class="num"><?= euros($total) ?></th><th></th></tr>
        </tfoot>
    </table>
<?php endif; ?>
<?php require __DIR__ . '/parciales/pie.php'; ?>
