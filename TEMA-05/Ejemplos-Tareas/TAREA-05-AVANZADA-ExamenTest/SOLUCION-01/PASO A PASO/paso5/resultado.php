<?php
/*
 * >>> PASO 5 de 7: T4 (revisar), T5 (entregar, con las preguntas en blanco), la corrección y T7 (salir) <<<
 *
 * TAREA-05 AVANZADA: Examen tipo test
 *  resultado.php — La página del estado ST3 (entregado): la nota y la corrección de cada pregunta.
 */
// incluir comun.php y exigir el estado ST3
require __DIR__ . '/comun.php';
exigirEstado(ST3);

// la página: la nota, la corrección pregunta a pregunta (acierto, fallo o en blanco) y el botón «Hacer otro examen»
$examen = $_SESSION['examen'];
cabecera('Examen entregado');
?>
<p class="nota"><?= e($examen['alumno']) ?>, tu nota es <strong><?= e(number_format($examen['nota'], 2, ',', '')) ?></strong></p>
<?php if ($examen['agotado']): ?>
    <p>El examen se entregó solo al acabarse el tiempo.</p>
<?php endif; ?>
<table>
    <tr><th>N.º</th><th>Pregunta</th><th>Tu respuesta</th><th>Respuesta correcta</th><th></th></tr>
    <?php foreach (preguntas() as $i => $pregunta): ?>
        <?php $respuesta = $examen['respuestas'][$i]; ?>
        <tr>
            <td><?= $i + 1 ?></td>
            <td><?= e($pregunta['texto']) ?></td>
            <td><?= $respuesta === null ? '<em>en blanco</em>' : e($pregunta['opciones'][$respuesta]) ?></td>
            <td><?= e($pregunta['opciones'][$pregunta['correcta']]) ?></td>
            <td><?= $respuesta === null ? '—' : ($respuesta === $pregunta['correcta'] ? '✔ acierto' : '✘ fallo') ?></td>
        </tr>
    <?php endforeach; ?>
</table>
<form method="post" action="evento.php">
    <?php campoPaso(); ?>
    <button name="salir">Hacer otro examen</button>
</form>
<?php
pie();
