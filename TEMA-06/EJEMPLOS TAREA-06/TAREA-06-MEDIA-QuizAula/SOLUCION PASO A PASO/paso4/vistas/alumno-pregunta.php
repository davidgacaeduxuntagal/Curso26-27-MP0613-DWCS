<?php
/*
 * vistas/alumno-pregunta.php: el bloque "pregunta" de la pantalla del alumno (lo envía PantallaAlumno por AJAX).
 * Datos: $partida (Partida), $pregunta (Pregunta, la actual) y $mia (?array: su respuesta a esa pregunta).
 */
use QuizAula\Modelo\Estado;
?>
<!-- terminada: un mensaje; preparada: que se prepare; abierta y sin responder: un botón por opción (data-opcion) dentro de un div con el número de la pregunta (data-numero); abierta y respondida: su respuesta; cerrada: la correcta y su resultado -->
<?php if ($partida->estado === Estado::Terminada): ?>
    <h2>La partida ha terminado</h2>
    <p>¡Gracias por jugar! Mira tu puesto en el marcador.</p>
<?php else: ?>
    <h2>Pregunta <?= $partida->numero ?> de <?= $partida->total ?></h2>
    <?php if ($partida->estado === Estado::Espera): ?>
        <p class="aviso">Prepárate: la pregunta se abrirá enseguida.</p>
    <?php else: ?>
        <p class="enunciado"><?= e($pregunta->enunciado) ?></p>
        <?php if ($partida->estado === Estado::Abierta && $mia === null): ?>
            <div class="respuestas" data-numero="<?= $partida->numero ?>">
                <?php foreach ($pregunta->opciones as $letra => $texto): ?>
                    <button type="button" class="opcion-<?= $letra ?>" data-opcion="<?= $letra ?>"><?= e($pregunta->texto($letra)) ?></button>
                <?php endforeach; ?>
            </div>
        <?php elseif ($partida->estado === Estado::Abierta): ?>
            <p class="aviso">Has respondido <strong><?= e($pregunta->texto($mia['opcion'])) ?></strong>. Espera a que se cierre la pregunta.</p>
        <?php else: ?>
            <p>Respuesta correcta: <strong><?= e($pregunta->texto($pregunta->correcta)) ?></strong></p>
            <?php if ($mia === null): ?>
                <p class="aviso">No respondiste a esta pregunta.</p>
            <?php elseif ($mia['puntos'] > 0): ?>
                <p class="bien">¡Acertaste! +<?= $mia['puntos'] ?> puntos</p>
            <?php else: ?>
                <p class="mal">Fallaste: respondiste <?= e($pregunta->texto($mia['opcion'])) ?></p>
            <?php endif; ?>
        <?php endif; ?>
    <?php endif; ?>
<?php endif; ?>
