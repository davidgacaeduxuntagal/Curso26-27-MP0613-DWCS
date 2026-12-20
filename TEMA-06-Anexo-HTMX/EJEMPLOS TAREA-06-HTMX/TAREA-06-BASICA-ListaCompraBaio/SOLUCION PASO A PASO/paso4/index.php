<?php
/*
 * >>> PASO 4 de 4 (ÚLTIMO): SOLUCIÓN COMPLETA <<<
 *
 * TAREA-06 BÁSICA (htmx): Lista de la compra del Bar Baio
 *  - index.php dibuja la página ENTERA con la lista de datos/lista.json (cada fila con htmlFila());
 *  - el formulario y los botones llevan atributos hx-*: htmx hace la petición a acciones.php sin recargar la
 *    página y mete el FRAGMENTO de HTML que devuelve el servidor donde dicen hx-target y hx-swap
 *    (con Jaxon, el servidor devolvía órdenes en JSON: assign, append...; con htmx devuelve directamente el HTML).
 */
declare(strict_types=1);

require __DIR__ . '/config.php';
require __DIR__ . '/funciones.php';

// la sesión y su token CSRF (va en hx-headers del <body>: htmx lo manda en la cabecera X-CSRF-Token de cada petición)
iniciarSesion();
$token = tokenCsrf();

// leer la lista compartida (si todavía no existe datos/lista.json, la de datos/lista-inicial.json)
$lista = leerLista();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Lista de la compra · Bar Baio</title>
    <!-- configuración de htmx (responseHandling): las respuestas 422 (errores de validación) también se intercambian, pero cuentan como fallidas -->
    <meta name="htmx-config" content='{"responseHandling": [{"code": "204", "swap": false}, {"code": "[23]..", "swap": true}, {"code": "422", "swap": true, "error": true}, {"code": "403", "swap": true, "error": true}, {"code": "[45]..", "swap": false, "error": true}]}'>
    <link rel="stylesheet" href="estilos.css">
    <!-- htmx 2.0.11 (https://htmx.org, licencia 0BSD) -->
    <script src="js/htmx.min.js"></script>
</head>
<!-- el token CSRF en hx-headers del <body>: todos los elementos de la página lo heredan y lo mandan en cada petición -->
<body hx-headers='{"X-CSRF-Token": "<?= e($token) ?>"}'>
<header>
    <h1>Lista de la compra</h1>
    <p>Bar Baio · la comparten la cocina y la barra: lo que apuntes aquí lo ven todos al abrir la página.</p>
</header>
<main>
    <noscript><p class="aviso">Esta página necesita JavaScript (htmx) para añadir, marcar y borrar productos.</p></noscript>

    <!-- el formulario hace un POST con htmx (hx-post); la fila que devuelve el servidor se añade al final de #lista (hx-target + hx-swap="beforeend") y, si ha ido bien, se vacía (hx-on) -->
    <form id="alta" hx-post="acciones.php?accion=anadir" hx-target="#lista" hx-swap="beforeend"
          hx-on::after-request="if (event.detail.successful) this.reset()">
        <label>Producto <input name="producto" required maxlength="40" autocomplete="off" placeholder="Grelos"></label>
        <label>Cantidad <input name="cantidad" required inputmode="decimal" value="1" size="5"></label>
        <label>Unidad
            <select name="unidad">
            <!-- una opción por cada unidad de la constante UNIDADES -->
<?php foreach (UNIDADES as $unidad): ?>
                <option><?= e($unidad) ?></option>
<?php endforeach; ?>
            </select>
        </label>
        <button>Añadir</button>
    </form>

    <!-- la caja de los errores: aquí pone htmx los mensajes de las respuestas 422 (HX-Retarget: #errores) -->
    <?= htmlErrores([]) ?>

    <!-- el contador, con htmlContador(): las respuestas traen otro igual con hx-swap-oob, que sustituye a este -->
    <?= htmlContador($lista) ?>

    <ul id="lista">
    <!-- una fila por producto, cada una con htmlFila() (la misma función que usa acciones.php para responder) -->
<?php foreach ($lista['productos'] as $producto): ?>
<?= htmlFila($producto) ?>
<?php endforeach; ?>
    </ul>

    <!-- «Quitar los comprados»: POST con confirmación; la respuesta (todas las filas que quedan) sustituye el contenido de #lista (innerHTML) -->
    <button id="quitar" hx-post="acciones.php?accion=quitar-comprados" hx-target="#lista" hx-swap="innerHTML"
            hx-confirm="¿Quitar de la lista todos los productos ya comprados?">Quitar los comprados</button>
</main>
<footer>
    <p>Los datos están en <code>datos/lista.json</code>. Abre la página en dos navegadores para ver que la lista es la misma.</p>
</footer>
</body>
</html>
