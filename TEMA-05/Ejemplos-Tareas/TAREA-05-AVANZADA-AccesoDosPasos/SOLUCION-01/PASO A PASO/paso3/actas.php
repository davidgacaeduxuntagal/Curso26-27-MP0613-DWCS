<?php
/*
 * >>> PASO 3 de 6: evento.php, la tabla, transitar() y el primer paso del acceso: T1 (contraseña con password_verify), el código, el buzón simulado y T4 (cancelar) <<<
 *
 * TAREA-05 AVANZADA: Acceso en dos pasos
 *  actas.php — Otra página del estado ST2, pero solo para el profesorado: además del estado, se exige el rol.
 */
// incluir comun.php y exigir el estado ST2
require __DIR__ . '/comun.php';
exigirEstado(ST2);

// TODO: control de acceso por rol: quien no es del profesorado vuelve a la zona privada con un aviso

// TODO: la página
