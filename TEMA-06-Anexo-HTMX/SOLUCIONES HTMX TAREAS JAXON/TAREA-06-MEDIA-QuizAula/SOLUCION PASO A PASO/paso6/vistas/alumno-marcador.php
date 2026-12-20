<?php
/*
 * vistas/alumno-marcador.php: el bloque "marcador" de la pantalla del alumno: sus puntos, su puesto y los cinco primeros.
 * Datos: $clasificacion, $alias, $puesto y $puntos.
 */
?>
<!-- los puntos y el puesto del alumno, y la clasificación (los cinco primeros) -->
<p>Tienes <strong><?= $puntos ?> puntos</strong> · Vas <strong><?= $puesto ?>.º</strong> de <?= count($clasificacion) ?></p>
<?= fragmento('clasificacion', ['clasificacion' => $clasificacion, 'limite' => 5, 'yo' => $alias]) ?>
