<?php
/*
 * >>> PASO 6 de 7: el tiempo límite: T6, el evento interno, que se genera en cualquier petición, y la recarga automática <<<
 *
 * TAREA-05 AVANZADA: Examen tipo test
 *  pregunta.php — La página del estado ST1 (respondiendo): la pregunta actual, sus opciones y la navegación.
 */
// incluir comun.php y exigir el estado ST1
require __DIR__ . '/comun.php';
exigirEstado(ST1);

// la pregunta actual y la respuesta que tiene guardada (null = en blanco)
$examen = $_SESSION['examen'];
$actual = $examen['actual'];
$pregunta = preguntas()[$actual];
$respuesta = $examen['respuestas'][$actual];

// la página: el enunciado de la pregunta
cabecera('Pregunta ' . ($actual + 1) . ' de ' . count(preguntas()));
?>
<p>Examen de <strong><?= e($examen['alumno']) ?></strong></p>
<p class="enunciado"><?= e($pregunta['texto']) ?></p>
<?php
?>

<!-- el formulario de la respuesta: un botón de radio por opción (marcada la que esté guardada) y «En blanco» -->
<form method="post" action="evento.php" class="ficha">
    <?php foreach ($pregunta['opciones'] as $i => $opcion): ?>
        <label><input type="radio" name="opcion" value="<?= $i ?>"<?= $respuesta === $i ? ' checked' : '' ?>> <?= e($opcion) ?></label>
    <?php endforeach; ?>
    <label><input type="radio" name="opcion" value=""<?= $respuesta === null ? ' checked' : '' ?>> <em>Dejar en blanco</em></label>
    <?php campoPaso(); ?>
    <button name="responder">Guardar y seguir</button>
</form>

<!-- la navegación: un botón por pregunta (se ve cuáles están contestadas) -->
<form method="post" action="evento.php" class="navegacion">
    <?php campoPaso(); ?>
    <?php foreach ($examen['respuestas'] as $i => $guardada): ?>
        <button name="ir" value="<?= $i + 1 ?>" class="<?= $guardada === null ? 'blanco' : 'contestada' ?><?= $i === $actual ? ' actual' : '' ?>"><?= $i + 1 ?></button>
    <?php endforeach; ?>
    <button name="revisar">Revisar y entregar</button>
</form>
<?php
pie();
