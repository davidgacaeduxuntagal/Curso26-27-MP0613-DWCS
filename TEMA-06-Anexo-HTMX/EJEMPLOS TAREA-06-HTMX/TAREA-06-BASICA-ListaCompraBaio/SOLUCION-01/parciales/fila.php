<?php
/*
 * parciales/fila.php: la plantilla del <li> de UN producto. La incluye htmlFila() (funciones.php), que le da la
 * variable $producto: así la fila sale igual al cargar la página (index.php) y en las respuestas a htmx
 * (acciones.php). Todo lo que ha escrito alguien se escapa con e(): este HTML acaba dentro de la página.
 */
// el <li> con su id (producto-N), el producto, la cantidad y la unidad; con la clase comprado (tachado) si ya está comprado
?>
<li id="producto-<?= $producto['id'] ?>"<?= $producto['comprado'] ? ' class="comprado"' : '' ?>>
    <span class="producto"><?= e($producto['producto']) ?></span>
    <span class="cantidad"><?= e(formatearCantidad($producto['cantidad'])) ?> <?= e($producto['unidad']) ?></span>
<?php
    // botón «Comprado» (si aún no lo está): POST con el id en hx-vals; la fila que vuelve sustituye a esta (closest li + outerHTML)
    if (!$producto['comprado']):
?>
    <button class="comprar" hx-post="acciones.php?accion=comprar" hx-vals='{"id": <?= $producto['id'] ?>}'
            hx-target="closest li" hx-swap="outerHTML">Comprado</button>
<?php
    endif;
    // botón «Borrar»: DELETE (htmx pone el id de hx-vals en la URL) con confirmación; la respuesta no trae fila, así que esta desaparece
?>
    <button class="borrar" hx-delete="acciones.php?accion=borrar" hx-vals='{"id": <?= $producto['id'] ?>}'
            hx-target="closest li"
            hx-swap="outerHTML swap:300ms"
            hx-confirm="¿Borrar «<?= e($producto['producto']) ?>» de la lista?">Borrar</button>
<?php
?>
</li>
<?php
