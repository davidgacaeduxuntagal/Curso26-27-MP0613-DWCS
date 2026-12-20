<?php
/*
 * >>> PASO 5 de 6: HX-Trigger stockCambiado: el resumen de la tienda se recarga solo (hx-trigger "from:body" y hx-include) y las filas agotadas en rojo <<<
 *
 * TAREA-06 MEDIA: Stock de la tienda con htmx
 *  public/resumen.php: GET que hace htmx desde la sección #resumen cuando llega el evento stockCambiado (o cambia
 *  la tienda). hx-include="#filtro-tienda" añade la tienda elegida (?tienda=2). Devuelve el contenido del resumen.
 */
// arranque y sesión
require __DIR__ . '/../arranque.php';
exigirUsuario();

// validar la tienda y devolver su resumen
$tiendaId = leerId($_GET['tienda'] ?? null);
if ($tiendaId === null) {
    terminar(400, 'Petición no válida.');
}
$tienda = Stock::tienda($tiendaId);
if ($tienda === null) {
    terminar(404, 'Esa tienda no existe.');
}
echo htmlResumen($tienda, Stock::resumen($tiendaId));
