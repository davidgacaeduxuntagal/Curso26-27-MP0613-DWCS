<?php
/*
 * >>> PASO 3 de 7: evento.php (POST - redirección - GET con mensajes flash), la tabla, transitar() y T1 (empezar) <<<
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

<!-- TODO: el formulario de la respuesta: un botón de radio por opción (marcada la que esté guardada) y «En blanco» -->

<!-- TODO: la navegación: un botón por pregunta (se ve cuáles están contestadas) -->
<?php
pie();
