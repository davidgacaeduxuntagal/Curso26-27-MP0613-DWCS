<?php
/*
 * public/panel.php: atiende las peticiones de htmx del panel del profesorado. Es lo que con Jaxon eran la clase
 * registrada PanelProfesor y ajax.php: cada botón del panel hace un POST aquí con accion=abrir, accion=cerrar...
 * (el name/value del botón) y la respuesta es HTML: los bloques del panel, cada uno con su id y hx-swap-oob, y la
 * caja #aviso.
 * Cualquiera puede enviar un POST a esta dirección (con curl, o copiando una petición de la pestaña Red y
 * cambiándola), y no solo nuestra página. Por eso, en CADA petición: solo acciones de la lista blanca, la sesión y
 * el rol de profesor, el token CSRF y los datos validados. El profesor nunca envía el id de la partida: se usa SU
 * partida en curso.
 */
// arranque (sesión, clases y funciones)
require __DIR__ . '/../arranque.php';

use QuizAula\Sesion;

// 1) solo POST de htmx y una acción de la lista blanca, con todos los campos de texto (si no, 400)
$accion = accionPedida([
    'salir',
]);

// 2) la sesión de un profesor (sin ella, o con la de un alumno: 403 y HX-Redirect a profesor.php con el aviso)
$profesorId = Sesion::id(Sesion::PROFESOR);
if ($profesorId === null) {
    echarFuera('profesor.php', 'permiso');
}

// 3) el token CSRF de la cabecera X-CSRF-Token (403 si no es el de la sesión)
exigirToken();

// 4) Salir: cerrar la sesión y volver al formulario de acceso (HX-Redirect)
if ($accion === 'salir') {
    Sesion::salir();
    irA('profesor.php');
}

// TODO: 5) la acción, con sus datos validados. Una regla del juego que no se cumple (QuizException) es un aviso para el profesor; cualquier otro error, un aviso sin detalles técnicos
    // TODO: el sondeo envía las firmas de lo que ya tiene: solo van los bloques que han cambiado; si no ha cambiado ninguno, 204 (htmx no hace nada)
