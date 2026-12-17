<?php
/*
 * >>> PASO 2 de 7: la sesión, los estados con su página y el control de acceso por estado (cada página exige el suyo) <<<
 *
 * TAREA-05 AVANZADA: Examen tipo test
 *  index.php — La página del estado ST0 (portada): el nombre y el botón «Empezar».
 */
// incluir comun.php y exigir el estado ST0 (con un examen empezado, se va a su página)
require __DIR__ . '/comun.php';
exigirEstado(ST0);

// TODO: el nombre recordado en la cookie: se valida como cualquier otro dato que llega del navegador
$recordado = '';

// la página: cuántas preguntas tiene el examen
cabecera('Examen de sesiones y cookies');
?>
<p>El examen tiene <?= count(preguntas()) ?> preguntas de tipo test. Las preguntas en blanco y los fallos no restan.</p>
<!-- TODO: el formulario con el nombre (recordado, si hay cookie) y el botón «Empezar» -->
<?php
pie();
