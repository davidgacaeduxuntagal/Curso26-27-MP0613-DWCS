<?php
/*
 * >>> PASO 2 de 6: la sesión, los estados con su página y el control de acceso por estado (cada página exige el suyo) <<<
 *
 * TAREA-05 AVANZADA: Acceso en dos pasos
 *  privado.php — La página del estado ST2 (dentro): el contenido depende del rol del usuario.
 */
// incluir comun.php y exigir el estado ST2
require __DIR__ . '/comun.php';
exigirEstado(ST2);

// TODO: la página: el saludo y el contenido según el rol
?>
<!-- TODO: si este navegador es de confianza, hasta cuándo -->
<!-- TODO: el formulario «Cerrar la sesión» -->
<?php
