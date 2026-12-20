<?php
/*
 * >>> PASO 3 de 6: htmx en el login (hx-post, el error en su sitio y HX-Redirect) y en los filtros (hx-get al cambiar, hx-replace-url y fragmento según HX-Request) <<<
 *
 * TAREA-06 MEDIA: Stock de la tienda con htmx
 *  public/stock.php: PUT que hace htmx con el botón Guardar (hx-put, hx-include="closest tr": el input de las
 *  unidades y los ocultos producto y tienda). Si las unidades no valen responde 422 con la fila de edición y el
 *  error; si valen, guarda y responde con la fila normal y la cabecera HX-Trigger: stockCambiado.
 */
// TODO: arranque y sesión

// TODO: solo PUT (405 con Allow), con el token CSRF de la cabecera X-CSRF-Token y con el rol encargado (403)

// TODO: leer el cuerpo de la petición PUT (no está en $_POST) y validar el producto y la tienda

// TODO: validar las unidades (solo cifras, de 0 a 9999): si no valen, 422 y la fila de edición con el error y lo escrito

// TODO: guardar (si el producto no tenía fila en esa tienda, se crea) y responder con la fila normal
// TODO: avisar al navegador con un evento: los elementos con hx-trigger="stockCambiado from:body" se recargan
