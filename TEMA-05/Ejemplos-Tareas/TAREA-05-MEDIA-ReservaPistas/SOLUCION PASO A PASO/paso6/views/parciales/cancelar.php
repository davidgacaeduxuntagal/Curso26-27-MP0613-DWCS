<?php
/*
 * views/parciales/cancelar.php: botón para cancelar $reserva (un formulario POST, nunca un enlace).
 * Usa $reserva, $csrf y $volver (a qué página vuelve cancelar.php: 'cuadrante' o 'mis-reservas').
 */
?>
<!-- formulario POST a cancelar.php con el token, el id de la reserva, su día y la página a la que volver -->
<form method="post" action="cancelar.php" class="en-linea">
    <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
    <input type="hidden" name="id" value="<?= $reserva->id ?>">
    <input type="hidden" name="fecha" value="<?= e($reserva->fecha) ?>">
    <input type="hidden" name="volver" value="<?= e($volver) ?>">
    <button class="cancelar">Cancelar</button>
</form>
