<?php
/*
 * 14-htmx4/lista.php
 * Una lista de tareas (guardada en la sesión) para ver la herencia EXPLÍCITA de htmx 4.
 *
 *  - <section hx-target:inherited="#lista">: todos los elementos de dentro que hacen peticiones (el formulario,
 *    "Recargar", "Borrar todas" y los "Borrar" de cada tarea) usan #lista como destino. En htmx 2 bastaba con
 *    hx-target="#lista" (se heredaba solo); en htmx 4, sin ":inherited", cada botón cambiaría SU PROPIO
 *    contenido (el destino por defecto es el propio elemento).
 *  - <body hx-headers:inherited='{"X-CSRF-Token": "..."}'>: lo mismo con el token CSRF. Si se escribe
 *    hx-headers sin ":inherited", en htmx 4 las peticiones no llevan el token y el servidor responde 403.
 *  - hx-ignore (en htmx 2: hx-disable): el texto de cada tarea lo escribe el usuario; htmx no procesa ningún
 *    atributo hx-* dentro de esa zona (además de escaparlo con e()).
 *  - hx-delete="tareas.php?id=3": en htmx 4 (como en htmx 2) los parámetros de DELETE van en la URL; y en
 *    htmx 4, a diferencia de htmx 2, hx-delete ya no envía los campos del formulario que lo contiene.
 *  - hx-on::after:request (htmx:after:request): el código ve los datos del evento directamente (ctx);
 *    si la respuesta es 200, vacía el formulario.
 *
 * Cómo probarlo: en la carpeta CODIGO EJEMPLOS, php -S localhost:8000
 * y abre http://localhost:8000/14-htmx4/lista.php
 */
declare(strict_types=1);

require __DIR__ . '/funciones.php';
require __DIR__ . '/vistas-lista.php';

$cabecera = e(json_encode(['X-CSRF-Token' => tokenCsrf()], JSON_THROW_ON_ERROR));
echo vistaInicioPagina('Lista de tareas (htmx 4: :inherited)', " hx-headers:inherited='$cabecera'");
?>
<section class="caja" hx-target:inherited="#lista">
    <form hx-post="tareas.php" hx-on::after:request="if (ctx.response?.status === 200) this.reset()">
        <label>Tarea: <input name="texto" required maxlength="100"></label>
        <button>Añadir</button>
    </form>
    <p>
        <button class="secundario" hx-get="tareas.php">Recargar</button>
        <button class="secundario" hx-delete="tareas.php?todas=1" hx-confirm="¿Borrar todas las tareas?">Borrar todas</button>
    </p>
    <ul id="lista"><?= vistaTareas() ?></ul>
</section>
</body>
</html>
