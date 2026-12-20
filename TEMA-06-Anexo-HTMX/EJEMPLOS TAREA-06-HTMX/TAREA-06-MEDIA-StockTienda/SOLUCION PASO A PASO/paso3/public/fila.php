<?php
/*
 * >>> PASO 3 de 6: htmx en el login (hx-post, el error en su sitio y HX-Redirect) y en los filtros (hx-get al cambiar, hx-replace-url y fragmento según HX-Request) <<<
 *
 * TAREA-06 MEDIA: Stock de la tienda con htmx
 *  public/fila.php: GET que hace htmx con los botones Editar y Cancelar. Devuelve UNA fila de la tabla: la normal
 *  o, con modo=editar, la de edición (con el <input type="number">). Como los botones llevan
 *  hx-target="closest tr" y hx-swap="outerHTML", esta fila sustituye a la fila entera de la página.
 */
// TODO: arranque y sesión

// TODO: leer y validar el producto, la tienda y el modo (ver o editar): todo lo que llega viene del cliente

// TODO: la fila de edición, solo para el rol encargado (aunque no vea el botón, cualquiera puede pedir la URL)

// TODO: la fila pedida, escrita con las mismas funciones que la tabla
