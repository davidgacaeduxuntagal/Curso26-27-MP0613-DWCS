<?php
/*
 * vistas/panel-respuestas.php: el bloque "respuestas" del panel: cuántos han respondido y el % de cada opción.
 * Datos: $partida (?Partida en curso), $pregunta (?Pregunta), $recuento (de Partida::recuento()) y $jugadores (int).
 */
use QuizAula\Modelo\Estado;
?>
<!-- sin partida o con la pregunta preparada, un aviso; si no, una fila por opción con su barra (progress), su % y cuántos -->
<?php if ($partida === null || $partida->estado === Estado::Espera): ?>
    <p>Las respuestas aparecerán aquí cuando abras la pregunta.</p>
<?php else: ?>
    <p>Han respondido <strong><?= array_sum(array_column($recuento, 'n')) ?> de <?= $jugadores ?></strong> jugadores.</p>
    <table class="recuento">
        <?php foreach ($recuento as $letra => $opcion): ?>
            <tr class="opcion-<?= $letra ?>">
                <th><?= e($pregunta->texto($letra)) ?></th>
                <td><progress max="100" value="<?= $opcion['porcentaje'] ?>"></progress></td>
                <td><?= $opcion['porcentaje'] ?> % (<?= $opcion['n'] ?>)</td>
            </tr>
        <?php endforeach; ?>
    </table>
<?php endif; ?>
