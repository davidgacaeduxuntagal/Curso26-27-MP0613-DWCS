<?php
/*
 * vistas/panel-partida.php: el bloque "partida" del panel del profesor (lo dibuja profesor.php al cargar y lo
 * envía panel.php a htmx). Sus botones hacen un POST de htmx a panel.php: name="accion" y value dicen qué botón es
 * (htmx envía el name/value del botón pulsado) y hx-vals añade otros datos. La respuesta llega fuera de banda.
 * Datos: $ultima (?Partida, la última partida), $partida (?Partida, la misma si sigue en curso), $pregunta (?Pregunta),
 * $cuestionarios (Cuestionario[]) y $jugadores (alias).
 */
use QuizAula\Modelo\Estado;
?>
<!-- sin partida en marcha, la última (si ha terminado) y los cuestionarios con su botón Empezar (hx-post con hx-vals); con partida, su código, la pregunta actual (la correcta, al cerrarla) y los botones que sirven en su estado (Terminar, con hx-confirm) -->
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
                <button type="button" hx-post="panel.php" name="accion" value="crearPartida"
                        hx-vals='{"cuestionario": <?= $cuestionario->id ?>}'>Empezar</button>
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
            <button type="button" hx-post="panel.php" name="accion" value="abrir">Abrir la pregunta</button>
        <?php elseif ($partida->estado === Estado::Abierta): ?>
            <button type="button" hx-post="panel.php" name="accion" value="cerrar">Cerrar la pregunta</button>
        <?php elseif ($partida->numero < $partida->total): ?>
            <button type="button" hx-post="panel.php" name="accion" value="siguiente">Siguiente pregunta</button>
        <?php else: ?>
            <button type="button" hx-post="panel.php" name="accion" value="siguiente">Terminar y ver la clasificación final</button>
        <?php endif; ?>
        <button type="button" class="secundario" hx-post="panel.php" name="accion" value="terminar"
                hx-confirm="¿Seguro que quieres terminar la partida?">Terminar la partida</button>
    </p>
    <!-- los jugadores que se han unido -->
    <p class="jugadores">Jugadores (<?= count($jugadores) ?>): <?= $jugadores === [] ? 'todavía no ha entrado nadie' : e(implode(', ', $jugadores)) ?></p>
<?php endif; ?>
