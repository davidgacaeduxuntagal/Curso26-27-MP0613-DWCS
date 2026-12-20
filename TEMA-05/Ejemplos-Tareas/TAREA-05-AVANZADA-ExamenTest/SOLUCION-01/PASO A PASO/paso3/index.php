<?php
/*
 * >>> PASO 3 de 7: evento.php (POST - redirección - GET con mensajes flash), la tabla, transitar() y T1 (empezar) <<<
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
<!-- el formulario con el nombre (recordado, si hay cookie) y el botón «Empezar» -->
<form method="post" action="evento.php" class="ficha">
    <label>Tu nombre <input name="nombre" maxlength="40" value="<?= e($recordado) ?>"></label>
    <?php campoPaso(); ?>
    <button name="empezar">Empezar el examen</button>
</form>
<?php
pie();
