<?php
/*
 * >>> PASO 2 de 6: la sesión, los estados con su página y el control de acceso por estado (cada página exige el suyo) <<<
 *
 * TAREA-05 AVANZADA: Acceso en dos pasos
 *  codigo.php — La página del estado ST1 (esperando el código): el segundo paso del acceso.
 */
// incluir comun.php y exigir el estado ST1
require __DIR__ . '/comun.php';
exigirEstado(ST1);

// TODO: la página: a quién se ha enviado el código y el enlace al buzón simulado
?>
<!-- TODO: el formulario del código (con la casilla «confiar en este navegador») y el botón «Reenviar» -->
<!-- TODO: el botón «Cancelar» -->
<?php
