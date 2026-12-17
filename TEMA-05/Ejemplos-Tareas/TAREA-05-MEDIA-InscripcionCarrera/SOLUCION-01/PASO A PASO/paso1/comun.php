<?php
/*
 * >>> PASO 1 de 6: descomposición del problema (solo TODOs, sin código PHP) <<<
 *
 * TAREA-05 MEDIA: Inscripción en la carrera solidaria "Rodeira Corre"
 *  - comun.php: lo que usan todas las páginas (sesión, constantes, funciones auxiliares).
 *  - El asistente guarda lo que se va rellenando en $_SESSION['inscripcion'] ('datos' y 'carrera');
 *    las inscripciones confirmadas, en $_SESSION['confirmadas']; los mensajes "flash", en $_SESSION['mensaje'].
 *  - La cookie "corredor" recuerda (si el usuario lo permite) su nombre, apellidos y correo durante 30 días.
 */

// TODO: iniciar (o reanudar) la sesión en TODAS las páginas, antes de cualquier salida

// TODO: constantes: fecha de la carrera, distancias (precio y edades), tallas y suplemento solidario
// TODO: constantes de la cookie que recuerda al corredor

// TODO: función auxiliar e(): escapar el texto para HTML

// TODO: función auxiliar irA(): redirigir a otra página y terminar el script

// TODO: función auxiliar campo(): valor de un campo de $_POST como texto ('' si falta o no es texto)

// TODO: función auxiliar guardarMensaje(): mensaje "flash" en la sesión para la página siguiente

// TODO: función auxiliar sacarMensaje(): devuelve el mensaje flash (o null) y lo borra de la sesión

// TODO: función auxiliar edadEnLaCarrera(): años que tiene el corredor el día de la carrera

// TODO: función auxiliar distanciaPermitida(): ¿puede correr esa distancia con esa edad?

// TODO: función auxiliar precio(): precio de la distancia más el suplemento solidario

// TODO: función auxiliar euros(): 12.5 -> "12,50 €"

// TODO: función auxiliar corredorRecordado(): datos de la cookie, si existe y es válida (o null)
