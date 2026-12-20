<?php
/*
 * >>> PASO 6 de 6 (ÚLTIMO): SOLUCIÓN COMPLETA <<<
 *
 * TAREA-04 AVANZADA: Duelo en red
 *  partida.php?id=N&clave=X — La misma partida vista por el jugador A, por el jugador B o por un espectador.
 *  No hay sesiones: quién mira lo dice la clave de la URL. Los botones mandan los eventos por POST y, si la
 *  transición se hace, se redirige (POST - redirección - GET) para que recargar no repita la jugada.
 */
// incluir bd.php, automata.php y plantilla.php
require_once __DIR__ . '/bd.php';
require_once __DIR__ . '/automata.php';
require_once __DIR__ . '/plantilla.php';

// la partida (id por GET; si no existe, a la portada) y quién mira: 'A', 'B' o '' según la clave
$id = idValido($_GET['id'] ?? null);
$partida = $id > 0 ? partida($id) : null;
if ($partida === null) {
    redirigir('index.php');
}
$quien = quien($partida, $_GET['clave'] ?? null);
$aviso = '';

// los eventos (POST): cada botón es un evento; transitar() hace el resto. Si hay transición, se redirige
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $resultado = ['ok' => false, 'aviso' => 'Operación no válida.'];
    if (isset($_POST['unirse'])) {
        $resultado = transitar($id, EE2, $quien, $_POST);
        if ($resultado['ok']) {
            redirigir("partida.php?id=$id&clave=" . clave($id, 'B'));      // quien se une es el jugador B: se lleva su clave
        }
    }
    // Jugar
    if (isset($_POST['jugar'])) {
        $resultado = transitar($id, EE3, $quien, $_POST);
    }
    // Abandonar
    if (isset($_POST['abandonar'])) {
        $resultado = transitar($id, EE5, $quien);
    }
    if ($resultado['ok']) {
        redirigir("partida.php?id=$id" . ($quien !== '' ? '&clave=' . clave($id, $quien) : ''));
    }
    $aviso = $resultado['aviso'];
    $partida = partida($id);                                  // la página se dibuja con lo que hay AHORA en la base de datos
}

// lo que necesita la página: el estado, los nombres, MI jugada de la ronda en curso (nunca la del rival) y las rondas resueltas
$estado = (int) $partida['estado'];
$nombres = ['A' => $partida['jugador_a'], 'B' => $partida['jugador_b'] ?? '¿?'];
$rival = $quien === 'A' ? 'B' : 'A';
$miJugada = $quien !== '' ? $partida['jugada_' . strtolower($quien)] : null;
$rondas = rondas($id);
$refresco = 0;
// refresco automático: solo para quien está esperando al otro (A sin rival; quien ya ha jugado; los espectadores)
if (($estado === ST1 && $quien === 'A') || ($estado === ST2 && ($quien === '' || $miJugada !== null))) {
    $refresco = REFRESCO;
}

cabecera('Partida n.º ' . $id, $refresco);
?>
<!-- el aviso (escapado) -->
<?php if ($aviso !== ''): ?>
    <p class="aviso"><?= e($aviso) ?></p>
<?php endif; ?>

<!-- ES de ST1 (esperando rival): al jugador A, el enlace de invitación; a los demás, el formulario «Unirse» -->
<?php if ($estado === ST1 && $quien === 'A'): ?>
    <p>Esperando rival, <?= e($nombres['A']) ?>. Pásale este enlace a quien quieras retar:</p>
    <p><a href="partida.php?id=<?= $id ?>">Enlace de invitación a la partida n.º <?= $id ?></a></p>
<?php elseif ($estado === ST1): ?>
    <p><strong><?= e($nombres['A']) ?></strong> espera rival.</p>
    <form method="post" class="ficha">
        <label>Tu nombre <input name="nombre" maxlength="20"></label>
        <button name="unirse">Unirse a la partida</button>
    </form>
<?php endif; ?>

<!-- el marcador (desde que hay rival) -->
<?php if ($estado !== ST1 && $partida['jugador_b'] !== null): ?>
    <p class="marcador"><?= e($nombres['A']) ?> <strong><?= e($partida['puntos_a']) ?> – <?= e($partida['puntos_b']) ?></strong> <?= e($nombres['B']) ?></p>
<?php endif; ?>

<!-- ES de ST2 (ronda abierta): a quien no ha jugado, los tres botones; a quien ya ha jugado, SU jugada; al espectador, nada de las jugadas -->
<?php if ($estado === ST2): ?>
    <h2>Ronda <?= e($partida['ronda']) ?></h2>
    <?php if ($quien === ''): ?>
        <p>Ronda en juego: las jugadas se verán cuando hayan elegido los dos.</p>
    <?php elseif ($miJugada !== null): ?>
        <p>Has elegido <strong><?= e(JUGADAS[$miJugada]) ?></strong>. Esperando a <?= e($nombres[$rival]) ?>…</p>
    <?php else: ?>
        <!-- del rival solo se dice SI ha elegido, nunca QUÉ -->
        <p><?= e($nombres[$rival]) ?> <?= $partida['jugada_' . strtolower($rival)] !== null ? 'ya ha elegido' : 'todavía está pensando' ?>. Elige tú:</p>
        <form method="post">
            <?php foreach (JUGADAS as $jugada => $texto): ?>
                <button name="jugar" value="<?= e($jugada) ?>" class="jugada"><?= e($texto) ?></button>
            <?php endforeach; ?>
        </form>
    <?php endif; ?>
<?php endif; ?>

<!-- ES de ST4 (terminada) y de ST5 (abandonada o cancelada) -->
<?php if ($estado === ST4): ?>
    <p class="final">🏆 Gana <?= e($nombres[$partida['ganador']]) ?> por <?= e(max($partida['puntos_a'], $partida['puntos_b'])) ?> a <?= e(min($partida['puntos_a'], $partida['puntos_b'])) ?>.</p>
<?php elseif ($estado === ST5 && $partida['ganador'] !== null): ?>
    <p class="final"><?= e($nombres[$partida['ganador'] === 'A' ? 'B' : 'A']) ?> ha abandonado: gana <?= e($nombres[$partida['ganador']]) ?>.</p>
<?php elseif ($estado === ST5): ?>
    <p class="final">Partida cancelada antes de empezar.</p>
<?php endif; ?>

<!-- las rondas ya resueltas: las jugadas de los dos y quién ganó cada una -->
<?php if ($rondas !== []): ?>
    <h2>Rondas</h2>
    <table>
        <tr><th>Ronda</th><th><?= e($nombres['A']) ?></th><th><?= e($nombres['B']) ?></th><th>Gana</th></tr>
        <?php foreach ($rondas as $ronda): ?>
            <tr>
                <td><?= e($ronda['numero']) ?></td>
                <td><?= e(JUGADAS[$ronda['jugada_a']]) ?></td>
                <td><?= e(JUGADAS[$ronda['jugada_b']]) ?></td>
                <td><?= e($ronda['ganador'] === null ? 'Empate' : $nombres[$ronda['ganador']]) ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
<?php endif; ?>

<!-- el botón «Abandonar» (o «Cancelar»), solo para los jugadores y mientras la partida no ha terminado -->
<?php if ($quien !== '' && ($estado === ST1 || $estado === ST2)): ?>
    <form method="post">
        <button name="abandonar" class="peligro"><?= $estado === ST1 ? 'Cancelar la partida' : 'Abandonar la partida' ?></button>
    </form>
<?php endif; ?>
<p><a href="index.php">Volver a la portada</a></p>
<?php
pie();
