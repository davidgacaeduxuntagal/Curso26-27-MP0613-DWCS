<?php
/*
 * >>> PASO 4 de 6: editar las unidades en la fila: hx-get devuelve la fila con el input, hx-put la guarda (php://input) y el error 422 se ve dentro de la fila (responseHandling) <<<
 *
 * TAREA-06 MEDIA: Stock de la tienda con htmx
 *  public/logout.php: cierra la sesión. Solo por POST (el botón Salir es un formulario normal, sin htmx).
 */
// arranque: configuración, clases y sesión
require __DIR__ . '/../arranque.php';

// solo por POST: un enlace o una imagen de otra web no pueden cerrar la sesión
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: panel.php');
    exit;
}

// TODO: el token CSRF del campo oculto (este formulario no lo envía htmx, así que no lleva la cabecera de hx-headers)

// cerrar la sesión y volver al login con un aviso (PRG)
Sesion::salir();
header('Location: login.php?aviso=salida');
exit;
