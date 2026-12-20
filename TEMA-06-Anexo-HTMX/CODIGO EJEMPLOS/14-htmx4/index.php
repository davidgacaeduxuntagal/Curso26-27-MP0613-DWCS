<?php
/*
 * 14-htmx4/index.php
 * Para saber más: tres ejemplos de los anteriores escritos para htmx 4.0.2 (publicada el 18-11-2026 con la
 * etiqueta "next" de npm; el resto de ejemplos usa htmx 2.0.11, la versión estable). htmx 4 es una reescritura:
 * usa fetch() en vez de XMLHttpRequest y cambia algunos nombres y comportamientos. Guía oficial de migración:
 * "htmx-upgrade-from-htmx2" (en la documentación de htmx 4).
 *
 * Cómo probarlo: en la carpeta CODIGO EJEMPLOS, php -S localhost:8000
 * y abre http://localhost:8000/14-htmx4/
 */
declare(strict_types=1);

require __DIR__ . '/funciones.php';

echo vistaInicioPagina('htmx 4: lo que cambia');
?>
<table>
    <thead><tr><th>htmx 2.0.11</th><th>htmx 4.0.2</th><th>Ejemplo</th></tr></thead>
    <tbody>
    <tr><td>Los atributos se heredan de los antepasados (<code>hx-target</code> en un contenedor)</td>
        <td>Herencia explícita: <code>hx-target:inherited="#lista"</code></td><td><a href="lista.php">lista.php</a></td></tr>
    <tr><td>Las respuestas 4xx / 5xx no se intercambian (hacía falta <code>responseHandling</code>)</td>
        <td>Se intercambian todas salvo 204 y 304 (<code>noSwap: [204, 304]</code>)</td><td><a href="formulario.php">formulario.php</a></td></tr>
    <tr><td>Eventos <code>htmx:afterSwap</code>, <code>htmx:beforeRequest</code>… (<code>hx-on::after-swap</code>)</td>
        <td><code>htmx:after:swap</code>, <code>htmx:before:request</code>… (<code>hx-on::after:swap</code>)</td><td><a href="hola.php">hola.php</a></td></tr>
    <tr><td><code>htmx:afterSwap</code> se lanza en el destino</td>
        <td><code>htmx:after:swap</code> se lanza en el elemento que hizo la petición</td><td><a href="hola.php">hola.php</a></td></tr>
    <tr><td><code>hx-disable</code>: htmx no procesa esa zona</td><td><code>hx-ignore</code></td><td><a href="lista.php">lista.php</a></td></tr>
    <tr><td><code>hx-disabled-elt</code>: desactivar elementos durante la petición</td><td><code>hx-disable</code></td><td><a href="formulario.php">formulario.php</a></td></tr>
    <tr><td>Cabeceras de petición <code>HX-Trigger</code> (id) y <code>HX-Trigger-Name</code>; <code>HX-Target</code> (id)</td>
        <td><code>HX-Source</code> y <code>HX-Target</code> con el formato <code>etiqueta#id</code>; nueva <code>HX-Request-Type</code></td><td><a href="hola.php">hola.php</a></td></tr>
    <tr><td><code>hx-delete</code> envía los campos del formulario que lo contiene</td>
        <td>Como <code>hx-get</code>: no; hay que usar <code>hx-include="closest form"</code></td><td><a href="lista.php">lista.php</a></td></tr>
    <tr><td><code>HX-Trigger</code> (respuesta): los eventos se lanzan antes de intercambiar</td>
        <td>Se lanzan al final de la petición, después de intercambiar</td><td>—</td></tr>
    <tr><td>Código 286 para parar el sondeo (<code>every 2s</code>)</td><td>No aparece en htmx.js 4.0.2</td><td>—</td></tr>
    <tr><td><code>selfRequestsOnly</code>, <code>allowEval</code>, <code>allowScriptTags</code></td>
        <td>Desaparecen; las peticiones usan <code>fetch</code> con <code>mode: 'same-origin'</code></td><td>—</td></tr>
    </tbody>
</table>
<p class="nota">El lado del servidor apenas cambia: el PHP sigue devolviendo HTML y leyendo las mismas cabeceras
    (salvo <code>HX-Trigger</code> → <code>HX-Source</code>). <code>HX-Trigger-After-Swap</code> y
    <code>HX-Trigger-After-Settle</code> (respuesta) ya no existen.</p>
</body>
</html>
