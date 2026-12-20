<?php
/*
 * >>> PASO 2 de 6: sin htmx: clases Conexion, Usuario, Sesion y Stock, login clásico con PRG, logout por POST y el panel que pinta la tabla de stock con un formulario GET <<<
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
