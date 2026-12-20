<?php
/*
 * >>> PASO 2 de 6: la sesión, los estados con su página y el control de acceso por estado (cada página exige el suyo) <<<
 *
 * TAREA-05 AVANZADA: Acceso en dos pasos
 *  buzon.php — SIMULACIÓN del correo del usuario: muestra el código que se le "ha enviado". Solo tiene sentido
 *  (y solo se puede ver) en el estado ST1.
 */
// incluir comun.php y exigir el estado ST1
require __DIR__ . '/comun.php';
exigirEstado(ST1);

// TODO: la página: el código pendiente y lo que le queda de validez
