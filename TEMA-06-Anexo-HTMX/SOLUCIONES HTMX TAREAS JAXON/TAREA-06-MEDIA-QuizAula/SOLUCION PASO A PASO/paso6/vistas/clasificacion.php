<?php
/*
 * vistas/clasificacion.php: la tabla de la clasificación. La usan el panel del profesor (completa) y el marcador del
 * alumno (los cinco primeros, con su fila resaltada).
 * Datos: $clasificacion (de Partida::clasificacion()), $limite (?int: cuántas filas; null = todas) y $yo (?string: alias).
 */
?>
<!-- sin jugadores, un aviso; si no, una fila por jugador (puesto, alias y puntos), la del propio alumno resaltada -->
<?php if ($clasificacion === []): ?>
    <p>Todavía no hay jugadores.</p>
<?php else: ?>
    <table class="clasificacion">
        <tr><th>Puesto</th><th>Alias</th><th>Puntos</th></tr>
        <?php foreach (array_slice($clasificacion, 0, $limite) as $i => $fila): ?>
            <tr<?= $fila['alias'] === $yo ? ' class="yo"' : '' ?>>
                <td><?= $i + 1 ?>.º</td>
                <td><?= e($fila['alias']) ?></td>
                <td><?= $fila['puntos'] ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
<?php endif; ?>
