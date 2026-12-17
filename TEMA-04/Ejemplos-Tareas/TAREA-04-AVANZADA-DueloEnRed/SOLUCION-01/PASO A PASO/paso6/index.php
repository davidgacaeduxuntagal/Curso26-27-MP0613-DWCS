<?php
/*
 * >>> PASO 6 de 6 (ÚLTIMO): SOLUCIÓN COMPLETA <<<
 *
 * TAREA-04 AVANZADA: Duelo en red
 *  index.php — La portada: crear una partida (T1 del autómata), las partidas que esperan rival, las que se están
 *  jugando y la clasificación.
 */
// incluir bd.php, automata.php (los estados) y plantilla.php
require_once __DIR__ . '/bd.php';
require_once __DIR__ . '/automata.php';
require_once __DIR__ . '/plantilla.php';

// T1 (ST0 + Crear): leer el nombre (PL1); si es válido, crear() y redirigir a la partida CON LA CLAVE del jugador A
$aviso = '';
if (isset($_POST['crear'])) {
    $nombre = leerNombre($_POST);
    if ($nombre === null) {
        $aviso = MENSAJE_NOMBRE;
    } else {
        $id = crear($nombre);
        redirigir("partida.php?id=$id&clave=" . clave($id, 'A'));
    }
}

// las consultas de la portada: las partidas que esperan rival (ST1) y las que se están jugando (ST2)
$esperan = partidasEnEstado(ST1);
$jugando = partidasEnEstado(ST2);
// la clasificación
$clasificacion = clasificacion();

cabecera('Piedra, papel o tijera');
?>
<!-- el aviso y el formulario «Crear partida» (nombre) -->
<?php if ($aviso !== ''): ?>
    <p class="aviso"><?= e($aviso) ?></p>
<?php endif; ?>
<form method="post" action="index.php" class="ficha">
    <label>Tu nombre <input name="nombre" maxlength="20"></label>
    <button name="crear">Crear partida</button>
</form>

<!-- las partidas que esperan rival (enlace para unirse) y las que se están jugando (enlace para mirar) -->
<h2>Partidas que esperan rival</h2>
<ul>
    <?php foreach ($esperan as $partida): ?>
        <li><a href="partida.php?id=<?= e($partida['id']) ?>">Jugar contra <?= e($partida['jugador_a']) ?></a></li>
    <?php endforeach; ?>
    <?php if ($esperan === []): ?>
        <li>Ahora mismo no hay ninguna: crea tú una.</li>
    <?php endif; ?>
</ul>
<h2>Se están jugando</h2>
<ul>
    <?php foreach ($jugando as $partida): ?>
        <li><a href="partida.php?id=<?= e($partida['id']) ?>"><?= e($partida['jugador_a']) ?> <?= e($partida['puntos_a']) ?> – <?= e($partida['puntos_b']) ?> <?= e($partida['jugador_b']) ?></a></li>
    <?php endforeach; ?>
    <?php if ($jugando === []): ?>
        <li>Ninguna.</li>
    <?php endif; ?>
</ul>

<!-- la clasificación: jugador, partidas jugadas y ganadas -->
<h2>Clasificación</h2>
<table>
    <tr><th>Jugador</th><th>Ganadas</th><th>Jugadas</th></tr>
    <?php foreach ($clasificacion as $fila): ?>
        <tr><td><?= e($fila['jugador']) ?></td><td><?= e($fila['ganadas']) ?></td><td><?= e($fila['jugadas']) ?></td></tr>
    <?php endforeach; ?>
</table>
<?php
pie();
