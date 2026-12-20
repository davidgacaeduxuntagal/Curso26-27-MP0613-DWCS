<?php
/*
 * >>> PASO 2 de 6: conexión PDO, estados y eventos, y la portada con las partidas que esperan rival y las que se están jugando <<<
 *
 * TAREA-04 AVANZADA: Duelo en red
 *  index.php — La portada: crear una partida (T1 del autómata), las partidas que esperan rival, las que se están
 *  jugando y la clasificación.
 */
// incluir bd.php, automata.php (los estados) y plantilla.php
require_once __DIR__ . '/bd.php';
require_once __DIR__ . '/automata.php';
require_once __DIR__ . '/plantilla.php';

// TODO: T1 (ST0 + Crear): leer el nombre (PL1); si es válido, crear() y redirigir a la partida CON LA CLAVE del jugador A

// las consultas de la portada: las partidas que esperan rival (ST1) y las que se están jugando (ST2)
$esperan = partidasEnEstado(ST1);
$jugando = partidasEnEstado(ST2);
// TODO: la clasificación

cabecera('Piedra, papel o tijera');
?>
<!-- TODO: el aviso y el formulario «Crear partida» (nombre) -->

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

<!-- TODO: la clasificación: jugador, partidas jugadas y ganadas -->
<?php
pie();
