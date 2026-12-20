<?php
/*
 * vistas/panel-partida.php: el bloque "partida" del panel del profesor (lo envía PanelProfesor por AJAX).
 * Datos: $ultima (?Partida, la última partida), $partida (?Partida, la misma si sigue en curso), $pregunta (?Pregunta),
 * $cuestionarios (Cuestionario[]) y $jugadores (alias).
 */
use QuizAula\Modelo\Estado;
?>
<!-- sin partida en marcha, la última (si ha terminado) y los cuestionarios con su botón Empezar; con partida, su código, la pregunta actual (la correcta, al cerrarla) y los botones que sirven en su estado -->
<?php if ($partida === null): ?>
    <?php if ($ultima !== null): ?>
        <p class="aviso">La partida <?= e($ultima->codigo) ?> (<?= e($ultima->titulo) ?>) ha terminado: abajo tienes la clasificación final.</p>
    <?php endif; ?>
    <h2>Tus cuestionarios</h2>
    <p>Elige uno para empezar una partida. El alumnado entrará con el código que aparecerá aquí.</p>
    <ul class="cuestionarios">
        <?php foreach ($cuestionarios as $cuestionario): ?>
            <li>
                <?= e($cuestionario->titulo) ?> (<?= $cuestionario->preguntas ?> preguntas)
                <button type="button" data-accion="empezar" data-cuestionario="<?= $cuestionario->id ?>">Empezar</button>
            </li>
        <?php endforeach; ?>
    </ul>
<?php else: ?>
    <p class="codigo">Código de la partida: <strong><?= e($partida->codigo) ?></strong></p>
    <h2><?= e($partida->titulo) ?> · Pregunta <?= $partida->numero ?> de <?= $partida->total ?></h2>
    <p class="estado estado-<?= $partida->estado->value ?>"><?= e($partida->estado->texto()) ?></p>
    <p class="enunciado"><?= e($pregunta->enunciado) ?></p>
    <ul class="opciones">
        <?php foreach ($pregunta->opciones as $letra => $texto): ?>
            <?php $marcar = $partida->estado === Estado::Cerrada && $letra === $pregunta->correcta; ?>
            <li class="opcion-<?= $letra ?><?= $marcar ? ' correcta' : '' ?>"><?= e($pregunta->texto($letra)) ?></li>
        <?php endforeach; ?>
    </ul>
    <p class="botones">
        <?php if ($partida->estado === Estado::Espera): ?>
            <button type="button" data-accion="abrir">Abrir la pregunta</button>
        <?php elseif ($partida->estado === Estado::Abierta): ?>
            <button type="button" data-accion="cerrar">Cerrar la pregunta</button>
        <?php elseif ($partida->numero < $partida->total): ?>
            <button type="button" data-accion="siguiente">Siguiente pregunta</button>
        <?php else: ?>
            <button type="button" data-accion="siguiente">Terminar y ver la clasificación final</button>
        <?php endif; ?>
        <button type="button" class="secundario" data-accion="terminar">Terminar la partida</button>
    </p>
    <!-- los jugadores que se han unido -->
    <p class="jugadores">Jugadores (<?= count($jugadores) ?>): <?= $jugadores === [] ? 'todavía no ha entrado nadie' : e(implode(', ', $jugadores)) ?></p>
<?php endif; ?>
