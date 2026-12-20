<?php
/*
 * vistas/alumno-pregunta.php: el bloque "pregunta" de la pantalla del alumno (lo dibuja alumno.php al cargar y lo
 * envía pantalla.php a htmx). Cada opción es un botón con hx-post a pantalla.php; el div que los contiene añade a
 * la petición la acción y el número de la pregunta (hx-vals, que se hereda) y desactiva los cuatro botones mientras
 * la respuesta va de camino (hx-disabled-elt). Qué pregunta está abierta y si se admite la respuesta lo decide el
 * servidor. Datos: $partida (Partida), $pregunta (Pregunta, la actual) y $mia (?array: su respuesta a esa pregunta).
 */
use QuizAula\Modelo\Estado;
?>
<!-- terminada: un mensaje; preparada: que se prepare; abierta y sin responder: un botón por opción (su name es opcion y su value, la letra) dentro de un div con la acción y el número de la pregunta (hx-vals); abierta y respondida: su respuesta; cerrada: la correcta y su resultado -->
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
            <div class="respuestas" hx-vals='{"accion": "responder", "numero": <?= $partida->numero ?>}'
                 hx-disabled-elt="#pregunta button">
                <?php foreach ($pregunta->opciones as $letra => $texto): ?>
                    <button type="button" class="opcion-<?= $letra ?>" hx-post="pantalla.php" name="opcion" value="<?= $letra ?>"><?= e($pregunta->texto($letra)) ?></button>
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
