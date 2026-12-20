<?php
/*
 * 14-htmx4/hola.php
 * El "hola mundo" con htmx 4.0.2. Los atributos hx-get / hx-post / hx-target son los mismos que en htmx 2.
 * Lo que cambia:
 *  - Cabeceras de la petición: HX-Source: button#boton-hola (en htmx 2: HX-Trigger: boton-hola) y
 *    HX-Target: div#saludo (en htmx 2: HX-Target: saludo); nueva HX-Request-Type: partial. saludo.php las
 *    enseña.
 *  - Eventos: hx-on::after:swap (htmx:after:swap) en vez de hx-on::after-swap (htmx:afterSwap). Y se lanza en
 *    el elemento que hace la petición (el botón): por eso aquí el hx-on va en el botón. En htmx 2,
 *    htmx:afterSwap se lanzaba en el destino (#saludo) y subía por sus antepasados: en el botón no se oía.
 *
 * Cómo probarlo: en la carpeta CODIGO EJEMPLOS, php -S localhost:8000
 * y abre http://localhost:8000/14-htmx4/hola.php    F12 → Red → la petición → cabeceras de la solicitud.
 */
declare(strict_types=1);

require __DIR__ . '/funciones.php';

echo vistaInicioPagina('Hola, mundo con htmx 4');
?>
<div class="caja">
    <button id="boton-hola" hx-get="saludo.php" hx-target="#saludo"
            hx-on::after:swap="this.textContent = 'Saludar otra vez'">Saludar</button>
    <form id="form-nombre" hx-post="saludo.php" hx-target="#saludo">
        <label>Tu nombre: <input name="nombre" maxlength="40"></label>
        <button>Saludarme</button>
    </form>
</div>
<div id="saludo" class="caja"><p class="nota">Aquí aparecerá el saludo.</p></div>
</body>
</html>
