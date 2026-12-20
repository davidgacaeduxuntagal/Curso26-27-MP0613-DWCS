<?php
/*
 * 08-paginacion-scroll/index.php
 * Menú del ejemplo: tres formas de recorrer los productos de la tienda (BD "proyecto") de 5 en 5 con htmx.
 *
 * Cómo probarlo: en la carpeta CODIGO EJEMPLOS, php -S localhost:8000
 * y abre http://localhost:8000/08-paginacion-scroll/
 */
declare(strict_types=1);

require __DIR__ . '/vistas.php';

echo vistaInicioPagina('Paginación y scroll infinito con htmx');
?>
<h1>Paginación y scroll infinito con htmx</h1>
<div class="caja">
    <ul>
        <li><a href="paginas.php">Anterior / siguiente</a>: <code>hx-get</code> + <code>hx-push-url</code>; el mismo
            PHP devuelve la página entera o solo el listado según la cabecera <code>HX-Request</code>.</li>
        <li><a href="cargar-mas.php">Cargar más</a>: el botón se sustituye a sí mismo
            (<code>hx-target="closest tr"</code> + <code>hx-swap="outerHTML"</code>).</li>
        <li><a href="scroll-infinito.php">Scroll infinito</a>: la última fila lleva
            <code>hx-trigger="revealed"</code> y <code>hx-swap="afterend"</code>.</li>
    </ul>
    <p class="nota">Abre F12 → Red para ver cada petición de htmx y el trozo de HTML que devuelve el servidor.</p>
</div>
<?= vistaFinPagina() ?>
