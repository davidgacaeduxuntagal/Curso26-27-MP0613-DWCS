<?php
/*
 * >>> PASO 6 de 7: el tiempo límite: T6, el evento interno, que se genera en cualquier petición, y la recarga automática <<<
 *
 * TAREA-05 AVANZADA: Examen tipo test
 *  revision.php — La página del estado ST2 (revisión): lo contestado en cada pregunta y el botón «Entregar».
 */
// incluir comun.php y exigir el estado ST2
require __DIR__ . '/comun.php';
exigirEstado(ST2);

// la página: una fila por pregunta con la respuesta guardada (o «en blanco») y un botón para volver a ella; la casilla y «Entregar»
$examen = $_SESSION['examen'];
$blancos = count(array_filter($examen['respuestas'], 'is_null'));
cabecera('Revisión del examen');
?>
<p>Examen de <strong><?= e($examen['alumno']) ?></strong>. Todavía no está entregado.</p>
<form method="post" action="evento.php">
    <?php campoPaso(); ?>
    <table>
        <tr><th>N.º</th><th>Pregunta</th><th>Tu respuesta</th><th></th></tr>
        <?php foreach (preguntas() as $i => $pregunta): ?>
            <tr>
                <td><?= $i + 1 ?></td>
                <td><?= e($pregunta['texto']) ?></td>
                <td><?= $examen['respuestas'][$i] === null ? '<em>en blanco</em>' : e($pregunta['opciones'][$examen['respuestas'][$i]]) ?></td>
                <td><button name="ir" value="<?= $i + 1 ?>" class="secundario">Cambiar</button></td>
            </tr>
        <?php endforeach; ?>
    </table>
</form>
<form method="post" action="evento.php" class="ficha">
    <?php campoPaso(); ?>
    <?php if ($blancos > 0): ?>
        <label><input type="checkbox" name="confirmo"> Entregar aunque haya preguntas en blanco (<?= $blancos ?>)</label>
    <?php endif; ?>
    <button name="entregar">Entregar el examen</button>
</form>
<?php
pie();
