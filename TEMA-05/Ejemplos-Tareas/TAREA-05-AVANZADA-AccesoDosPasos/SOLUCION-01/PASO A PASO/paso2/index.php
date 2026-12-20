<?php
/*
 * >>> PASO 2 de 6: la sesión, los estados con su página y el control de acceso por estado (cada página exige el suyo) <<<
 *
 * TAREA-05 AVANZADA: Acceso en dos pasos
 *  index.php — La página de los estados ST0 (anónimo: el formulario de acceso) y ST3 (bloqueado: cuánto falta).
 */
// incluir comun.php y exigir el estado ST0 o el ST3
require __DIR__ . '/comun.php';
exigirEstado(ST0, ST3);

// TODO: en ST3, los segundos de bloqueo que quedan (la página se recargará sola cuando termine)
$quedan = 0;

// la página
cabecera('Secretaría virtual del IES de Rodeira', $quedan > 0 ? $quedan + 1 : 0);
?>
<!-- TODO: ES de ST3: el aviso de bloqueo con el tiempo que falta -->
<!-- TODO: ES de ST0: el formulario de acceso (usuario y contraseña) -->
<p><small>Zona privada para el alumnado y el profesorado. El acceso se hace en dos pasos: contraseña y código de verificación.</small></p>
<?php
pie();
