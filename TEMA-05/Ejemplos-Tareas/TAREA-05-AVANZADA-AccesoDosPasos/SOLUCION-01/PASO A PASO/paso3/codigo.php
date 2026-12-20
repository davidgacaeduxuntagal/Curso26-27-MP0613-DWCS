<?php
/*
 * >>> PASO 3 de 6: evento.php, la tabla, transitar() y el primer paso del acceso: T1 (contraseña con password_verify), el código, el buzón simulado y T4 (cancelar) <<<
 *
 * TAREA-05 AVANZADA: Acceso en dos pasos
 *  codigo.php — La página del estado ST1 (esperando el código): el segundo paso del acceso.
 */
// incluir comun.php y exigir el estado ST1
require __DIR__ . '/comun.php';
exigirEstado(ST1);

// la página: a quién se ha enviado el código y el enlace al buzón simulado
$pendiente = $_SESSION['pendiente'];
cabecera('Verificación en dos pasos');
?>
<p>Hola, <strong><?= e(usuarios()[$pendiente['usuario']]['nombre']) ?></strong>. La contraseña es correcta.</p>
<p>Te hemos enviado un código de 6 cifras, que vale durante <?= SEGUNDOS_CODIGO ?> segundos.
    Como esto es una práctica, puedes verlo en el <a href="buzon.php">buzón simulado</a>.</p>
<?php
?>
<!-- TODO: el formulario del código (con la casilla «confiar en este navegador») y el botón «Reenviar» -->
<!-- el botón «Cancelar» -->
<form method="post" action="evento.php">
    <button name="cancelar" class="secundario">Cancelar</button>
</form>
<?php
pie();
