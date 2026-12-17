<?php
/*
 * >>> PASO 5 de 6: cookie para recordar los datos del corredor (con consentimiento) y olvidarlos <<<
 *
 * TAREA-05 MEDIA: Inscripción en la carrera solidaria "Rodeira Corre"
 *  - cancelar.php: no muestra nada; hace una acción (llega por POST en el campo "accion") y vuelve a
 *    index.php con un mensaje flash: cancelar el asistente, olvidar la cookie o cerrar la sesión.
 */
declare(strict_types=1);
require __DIR__ . '/comun.php';

// leer la acción (solo por POST: las acciones que cambian datos no van en un enlace)
$accion = $_SERVER['REQUEST_METHOD'] === 'POST' ? campo('accion') : '';

// cancelar: borrar el asistente de la sesión (las inscripciones confirmadas se quedan)
if ($accion === 'cancelar') {
    unset($_SESSION['inscripcion']);
    guardarMensaje('info', 'Inscripción cancelada. Puedes empezar otra cuando quieras.');
}

// olvidar: borrar la cookie (se "caduca" poniéndole una fecha pasada)
if ($accion === 'olvidar') {
    setcookie(COOKIE_CORREDOR, '', time() - 3600);
    unset($_SESSION['inscripcion']['datos']);
    guardarMensaje('info', 'Hemos olvidado tus datos en este navegador.');
}

// TODO: cerrar: vaciar la sesión y cambiar su identificador

// volver siempre a la página de inicio
irA('index.php');
