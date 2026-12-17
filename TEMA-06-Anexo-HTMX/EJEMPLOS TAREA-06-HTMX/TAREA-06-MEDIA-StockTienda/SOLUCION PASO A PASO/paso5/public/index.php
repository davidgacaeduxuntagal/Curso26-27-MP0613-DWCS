<?php
/*
 * >>> PASO 5 de 6: HX-Trigger stockCambiado: el resumen de la tienda se recarga solo (hx-trigger "from:body" y hx-include) y las filas agotadas en rojo <<<
 *
 * TAREA-06 MEDIA: Stock de la tienda con htmx
 *  La aplicación está en public/ (lo único que ve el navegador); config.php, arranque.php y las clases de src/
 *  quedan fuera. Páginas: login.php, panel.php y logout.php. Fragmentos que pide htmx: panel.php (con la cabecera
 *  HX-Request, solo la tabla), fila.php (una fila, normal o de edición), stock.php (PUT: guardar las unidades) y
 *  resumen.php (el resumen de la tienda).
 *  public/index.php: la entrada solo lleva al panel (y el panel, al login si no hay sesión).
 */
// ir al panel
header('Location: panel.php');
exit;
