<?php
/*
 * 13-seguridad/csp.php
 * Qué deja de funcionar con Content-Security-Policy (script-src 'self') y htmx con allowEval: false
 * (ver funciones.php). htmx usa eval / new Function para tres cosas, y con allowEval: false no las hace
 * (escribe htmx:evalDisallowedError en la consola):
 *   1. hx-on:...            no se ejecuta;
 *   2. hx-vals="js:{...}"   no se evalúa: no se envía ningún valor;
 *   3. filtros de hx-trigger (keyup[key=='Enter']): ¡OJO! el filtro no se puede evaluar y htmx lo trata como
 *      si siempre se cumpliera: la petición se hace con CADA tecla (htmx.js: maybeGenerateConditional
 *      devuelve function () { return true } cuando allowEval es false).
 * Además, la CSP bloquea los <script> de la página y los atributos onclick="...", y el <style> que añade htmx
 * (por eso includeIndicatorStyles: false y el estilo del indicador en estilos.css).
 * Con selfRequestsOnly: true (por defecto en htmx 2.0.11), htmx no hace peticiones a otro origen (evento
 * htmx:invalidPath); además, connect-src 'self' de la CSP también las bloquearía.
 *
 * Alternativas sin eval: atributos hx-* normales, hx-vals con JSON, un formulario (Enter lo envía) y, si hace
 * falta JavaScript, en un fichero .js propio con addEventListener (que sí permite script-src 'self').
 *
 * Cómo probarlo: en la carpeta CODIGO EJEMPLOS, php -S localhost:8000
 * y abre http://localhost:8000/13-seguridad/csp.php con F12 → Consola y F12 → Red abiertas.
 */
declare(strict_types=1);

require __DIR__ . '/funciones.php';

echo vistaPagina('CSP y allowEval: false', <<<'HTML'
    <div class="caja">
        <h2>1. hx-on (no se ejecuta)</h2>
        <button hx-on:click="this.textContent = '¡Ha funcionado!'">Pulsa (hx-on:click)</button>
        <button onclick="this.textContent = '¡Ha funcionado!'">Pulsa (onclick, bloqueado por la CSP)</button>
    </div>
    <div class="caja">
        <h2>2. hx-vals con js: (no se envía) y con JSON (sí)</h2>
        <button hx-get="eco.php" hx-vals='js:{"hora": new Date().toISOString()}' hx-target="#eco-vals">hx-vals="js:…"</button>
        <button hx-get="eco.php" hx-vals='{"ciudad": "Lugo"}' hx-target="#eco-vals">hx-vals con JSON</button>
        <p id="eco-vals"></p>
    </div>
    <div class="caja">
        <h2>3. Filtro de hx-trigger (se ignora: una petición con cada tecla)</h2>
        <input name="q" placeholder="Escribe y mira F12 → Red" hx-get="eco.php" hx-trigger="keyup[key=='Enter']" hx-target="#eco-filtro">
        <p id="eco-filtro"></p>
        <p class="nota">Alternativa sin eval: un formulario; Enter lo envía.</p>
        <form hx-get="eco.php" hx-target="#eco-formulario">
            <input name="q" placeholder="Escribe y pulsa Enter">
        </form>
        <p id="eco-formulario"></p>
    </div>
    <div class="caja">
        <h2>4. Petición a otro origen (selfRequestsOnly)</h2>
        <button hx-get="https://example.com/" hx-target="#eco-origen">Pedir https://example.com/</button>
        <p id="eco-origen">(htmx no hace la petición: en la consola, htmx:invalidPath)</p>
    </div>
    HTML);
