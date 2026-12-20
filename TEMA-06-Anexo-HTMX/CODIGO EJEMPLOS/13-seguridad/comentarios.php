<?php
/*
 * 13-seguridad/comentarios.php
 * XSS con htmx: los comentarios los escriben los usuarios y pueden traer HTML malicioso:
 *   <img src=x onerror="alert(...)">                               JavaScript en un atributo de evento
 *   <b onmouseover="alert(...)">                                   ídem, en una etiqueta "inofensiva"
 *   <div hx-get="secreto-mal.php" hx-trigger="load">               ¡atributos de htmx! htmx los procesaría y
 *                                                                  haría peticiones CON LA SESIÓN de quien lee
 * Tres capas de defensa:
 *   1. e() (htmlspecialchars) en TODO lo que escribe el usuario, también en los fragmentos que se devuelven a
 *      htmx. Con esto basta: el HTML se ve como texto.
 *   2. hx-disable en la zona del contenido del usuario: htmx no procesa ningún atributo hx-* dentro de ella
 *      (ni lo que ya hay ni lo que se añada). Es la red de seguridad si algún día se cuela HTML (un
 *      "permitimos formato" mal hecho, como el modo ?formato=1).
 *   3. La cabecera Content-Security-Policy (funciones.php): aunque se colara un onmouseover, el navegador no
 *      lo ejecuta (F12 → Consola muestra el bloqueo).
 * Pruébalo: abre comentarios.php (todo escapado) y comentarios.php?formato=1 (strip_tags: pasa el
 * onmouseover, pero la CSP lo bloquea, y pasa el div con hx-get, pero hx-disable lo desactiva). Si quitas
 * hx-disable del <section> y recargas ?formato=1, verás en F12 → Red cómo el div pide secreto-mal.php.
 *
 * Cómo probarlo: en la carpeta CODIGO EJEMPLOS, php -S localhost:8000
 * y abre http://localhost:8000/13-seguridad/comentarios.php
 */
declare(strict_types=1);

require __DIR__ . '/funciones.php';
require __DIR__ . '/comentarios-datos.php';

$formato = ($_GET['formato'] ?? '') === '1';
$lista = implode('', array_map(fn(array $c) => vistaComentario($c, $formato), leerComentarios()));
$csrf = e(tokenCsrf());
$aviso = $formato
    ? '<p class="aviso peligro">Modo <code>?formato=1</code>: se usa <code>strip_tags()</code> con etiquetas permitidas (INCORRECTO). <a href="comentarios.php">Volver al modo seguro</a>.</p>'
    : '<p class="nota">Todo se escapa con <code>e()</code>. <a href="comentarios.php?formato=1">Ver con strip_tags() (inseguro)</a>.</p>';
$valorFormato = $formato ? '1' : '0';

echo vistaPagina('XSS: comentarios de los clientes', <<<HTML
    $aviso
    <form class="caja" action="comentar.php" method="post"
          hx-post="comentar.php" hx-target="#comentarios" hx-swap="afterbegin">
        <input type="hidden" name="_csrf" value="$csrf">
        <input type="hidden" name="formato" value="$valorFormato">
        <p><label>Nombre: <input name="autor" required maxlength="30"></label></p>
        <p><label>Comentario: <input name="texto" required maxlength="300" size="60"
                  placeholder='Prueba: &lt;img src=x onerror=alert(1)&gt;'></label></p>
        <button>Comentar</button>
    </form>
    <!-- hx-disable: dentro de esta zona htmx no procesa NINGÚN atributo hx-* (contenido de los usuarios) -->
    <section id="comentarios" class="caja" hx-disable>
    $lista
    </section>
    HTML);
