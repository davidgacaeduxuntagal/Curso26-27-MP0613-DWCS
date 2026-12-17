<?php
/*
 * 13-seguridad/index.php
 * Seguridad con htmx: lo mismo que con Jaxon ("todo lo que llega viene del cliente") y algo más, porque con
 * htmx el servidor devuelve HTML que el navegador inserta y procesa (incluidos sus atributos hx-*).
 *
 * Cómo probarlo: en la carpeta CODIGO EJEMPLOS, php -S localhost:8000
 * y abre http://localhost:8000/13-seguridad/
 * Todas las páginas envían una cabecera Content-Security-Policy y configuran htmx con
 * <meta name="htmx-config"> (allowEval: false, allowScriptTags: false...): míralo en F12 → Red → la página →
 * cabeceras de respuesta, y en F12 → Elementos → <head>.
 */
declare(strict_types=1);

require __DIR__ . '/funciones.php';

echo vistaPagina('Seguridad con htmx', <<<'HTML'
    <div class="caja">
        <ul>
            <li><a href="comentarios.php">XSS</a>: escapar con <code>e()</code> también los fragmentos, y
                <code>hx-disable</code> en la zona del contenido de los usuarios.</li>
            <li><a href="csrf.php">CSRF</a>: token de la sesión en <code>hx-headers</code> del
                <code>&lt;body&gt;</code>, comprobado con <code>hash_equals()</code>; 403 si falta.</li>
            <li><a href="cabecera-hx.php">HX-Request no es autenticación</a>: cualquiera la envía con
                <code>curl</code>; la sesión y el rol se comprueban en cada petición.</li>
            <li><a href="csp.php">CSP y <code>allowEval: false</code></a>: qué deja de funcionar
                (<code>hx-on</code>, <code>js:</code>, filtros de <code>hx-trigger</code>) y
                <code>selfRequestsOnly</code>.</li>
        </ul>
    </div>
    HTML);
