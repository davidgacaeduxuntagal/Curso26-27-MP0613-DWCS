<?php
/*
 * views/cuadrante.php: el cuadrante de un día. Filas = horas, columnas = pistas.
 * Variables: $titulo, $fecha, $dias, $horas, $empezadas, $pistas, $ocupadas, $aviso (y $usuario, $csrf, $flash).
 */
?>
<?php require __DIR__ . '/parciales/cabecera.php'; ?>
<!-- título con el día y selector de día -->
<h2><?= e($titulo) ?></h2>
<?php $pagina = 'index.php'; require __DIR__ . '/parciales/dias.php'; ?>
<!-- aviso si el día pedido no era válido -->
<?php if ($aviso !== ''): ?>
    <p class="mensaje aviso"><?= e($aviso) ?></p>
<?php endif; ?>
<!-- sin sesión, explicar que para reservar hay que entrar -->
<?php if ($usuario === null): ?>
    <p class="nota">Para reservar una pista, <a href="login.php">inicia sesión</a>.</p>
<?php endif; ?>
<!-- los botones Cancelar de este cuadrante vuelven a él -->
<?php $volver = 'cuadrante'; ?>
<table class="cuadrante">
    <thead>
    <tr>
        <th>Hora</th>
        <!-- una columna por pista, con su deporte y su precio por hora -->
        <?php foreach ($pistas as $pista): ?>
            <th><?= e($pista->nombre) ?><small><?= e($pista->deporte) ?> · <?= euros($pista->precioHora) ?>/h</small></th>
        <?php endforeach; ?>
    </tr>
    </thead>
    <tbody>
    <!-- una fila por hora y, en cada celda, cómo está esa pista a esa hora -->
    <?php foreach ($horas as $hora): ?>
        <tr>
            <th><?= $hora ?>:00</th>
            <?php foreach ($pistas as $pista): ?>
                <?php $reserva = $ocupadas[$pista->id][$hora] ?? null; ?>
                <?php if ($reserva === null && in_array($hora, $empezadas, true)): ?>
                    <td class="pasada">—</td>
                <?php elseif ($reserva === null): ?>
                    <!-- libre: con sesión, botón Reservar (POST con el token, la pista, el día y la hora) -->
                    <?php if ($usuario !== null): ?>
                        <td class="libre">
                            <form method="post" action="reservar.php">
                                <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
                                <input type="hidden" name="pista" value="<?= $pista->id ?>">
                                <input type="hidden" name="fecha" value="<?= e($fecha) ?>">
                                <input type="hidden" name="hora" value="<?= $hora ?>">
                                <button>Reservar</button>
                            </form>
                        </td>
                    <?php else: ?>
                        <td class="libre">Libre</td>
                    <?php endif; ?>
                <?php else: ?>
                    <!-- ocupada por mí: "Tuya" -->
                    <?php if ($usuario !== null && $reserva->usuarioId === $usuario->id): ?>
                        <td class="tuya">Tuya
                            <!-- botón para cancelarla -->
                            <?php require __DIR__ . '/parciales/cancelar.php'; ?>
                        </td>
                    <!-- el administrador ve quién la ha reservado y también puede cancelarla -->
                    <?php elseif ($usuario !== null && $usuario->esAdmin()): ?>
                        <td class="ocupada"><?= e($reserva->nombreUsuario) ?>
                            <?php require __DIR__ . '/parciales/cancelar.php'; ?>
                        </td>
                    <?php else: ?>
                        <td class="ocupada">Ocupada</td>
                    <?php endif; ?>
                <?php endif; ?>
            <?php endforeach; ?>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
<?php require __DIR__ . '/parciales/pie.php'; ?>
