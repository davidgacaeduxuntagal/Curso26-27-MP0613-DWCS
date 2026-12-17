<?php
/*
 * 02-intercambios/index.php
 * DÓNDE se coloca la respuesta (hx-target) y CÓMO (hx-swap), con sus modificadores; hx-select para quedarse con
 * una parte de la respuesta; intercambios "fuera de banda" (hx-swap-oob) para cambiar varios sitios con una sola
 * respuesta; y las clases que pone htmx para animar (htmx-added, htmx-swapping, htmx-settling).
 *
 * Cómo probarlo: en la carpeta CODIGO EJEMPLOS, php -S localhost:8000
 * y abre http://localhost:8000/02-intercambios/
 * F12 > Red: mira la respuesta de cada petición (el trozo de HTML). F12 > Elementos: mira cómo aparecen y
 * desaparecen las clases htmx-swapping, htmx-added y htmx-settling durante los intercambios con retraso.
 *
 * Con Jaxon: assign(id, 'innerHTML', ...), append(...), prepend(...), remove(id)... eran órdenes que mandaba el
 * PHP; con htmx el PHP devuelve HTML y la página dice dónde (hx-target) y cómo (hx-swap). Varias órdenes de
 * Jaxon en una respuesta = una respuesta de htmx con elementos hx-swap-oob.
 */
declare(strict_types=1);

require __DIR__ . '/datos.php';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Intercambios con htmx</title>
    <link rel="stylesheet" href="estilos.css">
    <!-- htmx 2.0.11 (https://htmx.org, licencia 0BSD) -->
    <script src="js/htmx.min.js"></script>
</head>
<body>
<header class="cabecera">
    <strong>Bar Baio · intercambios con htmx</strong>
    <span>Mesa consultada: <span id="mesa-actual">ninguna</span></span>
</header>
<main>
    <h1>hx-target y hx-swap</h1>

    <h2>1. hx-target: dónde va la respuesta</h2>
    <section>
        <!-- "#id": el elemento con ese id (un selector CSS cualquiera también vale) -->
        <p><button hx-get="trozo.php?que=id" hx-target="#destino-id">hx-target="#destino-id"</button></p>
        <div id="destino-id" class="resultado"></div>

        <!-- "this": el propio elemento que tiene el atributo. Un <div> también puede hacer peticiones
             (su disparador por defecto es el clic) -->
        <div class="caja" hx-get="trozo.php?que=this" hx-target="this">
            Haz clic en este recuadro (hx-target="this"): la respuesta se coloca dentro de él.
        </div>

        <!-- "next .resultado": el SIGUIENTE elemento de la página (después de este) con la clase "resultado" -->
        <p><button hx-get="trozo.php?que=next" hx-target="next .resultado">hx-target="next .resultado"</button></p>
        <p class="pequeno">(este párrafo está en medio y no se toca)</p>
        <div class="resultado"></div>

        <!-- "find .resultado": el primer DESCENDIENTE con esa clase. El clic del botón "sube" hasta el <div>,
             que es quien tiene hx-get. -->
        <div class="caja" hx-get="trozo.php?que=find" hx-target="find .resultado">
            <button>Pulsar (el hx-get está en el recuadro)</button>
            <div class="resultado"></div>
        </div>

        <!-- "closest tr": el antepasado más cercano que sea un <tr>. hx-target y hx-swap están en la <table> y
             los botones de cada fila los HEREDAN (en htmx 2 los atributos se heredan de los antepasados);
             "closest tr" se busca desde el botón pulsado, así que cada botón cambia SU fila.
             La respuesta es un <tr> suelto: htmx 2 lo interpreta bien (lo mete en un <template> al analizarlo). -->
        <table hx-target="closest tr" hx-swap="outerHTML">
            <thead><tr><th>Tapa</th><th class="numero">Precio</th><th></th></tr></thead>
            <tbody>
            <?php foreach (array_keys(TAPAS) as $id): ?>
                <?= filaTapa($id), "\n" ?>
            <?php endforeach; ?>
            </tbody>
        </table>
    </section>

    <h2>2. hx-swap: cómo se coloca</h2>
    <section>
        <p>Cada botón pide un párrafo nuevo y lo coloca en la zona discontinua con un hx-swap distinto:</p>
        <p>
            <button hx-get="elemento.php?estilo=innerHTML" hx-target="#zona" hx-swap="innerHTML">innerHTML</button>
            <button hx-get="elemento.php?estilo=outerHTML" hx-target="#zona" hx-swap="outerHTML">outerHTML</button>
            <button hx-get="elemento.php?estilo=beforebegin" hx-target="#zona" hx-swap="beforebegin">beforebegin</button>
            <button hx-get="elemento.php?estilo=afterbegin" hx-target="#zona" hx-swap="afterbegin">afterbegin</button>
            <button hx-get="elemento.php?estilo=beforeend" hx-target="#zona" hx-swap="beforeend">beforeend</button>
            <button hx-get="elemento.php?estilo=afterend" hx-target="#zona" hx-swap="afterend">afterend</button>
            <button class="peligro" hx-get="elemento.php?estilo=delete" hx-target="#zona" hx-swap="delete">delete</button>
            <button class="secundario" hx-get="elemento.php?estilo=none" hx-target="#zona" hx-swap="none">none</button>
            <!-- Reiniciar: vuelve a pedir el contenido inicial de todo el bloque -->
            <button class="secundario" hx-get="elemento.php?estilo=reiniciar" hx-target="#demo-swap">Reiniciar</button>
        </p>
        <div id="demo-swap">
            <div id="zona" class="zona"><p>Contenido inicial de la zona.</p></div>
        </div>
        <p class="pequeno">Con <code>none</code> no se coloca nada en la zona, pero la respuesta trae un elemento
            hx-swap-oob que sí se coloca aquí: <strong id="hora-none">—</strong>.
            Después de <code>delete</code> la zona ya no existe: pulsa Reiniciar.</p>
    </section>

    <h2>3. Modificadores de hx-swap</h2>
    <section>
        <p>
            <!-- swap:1s: espera 1 s antes de quitar lo viejo; mientras, el destino lleva la clase htmx-swapping -->
            <button hx-get="elemento.php?estilo=innerHTML" hx-target="#zona-mod" hx-swap="innerHTML swap:1s">swap:1s</button>
            <!-- settle:1s: lo nuevo lleva htmx-added durante 1 s y el destino, htmx-settling (borde naranja) -->
            <button hx-get="elemento.php?estilo=innerHTML" hx-target="#zona-mod" hx-swap="innerHTML settle:1s">settle:1s</button>
            <!-- transition:true: usa la API View Transitions del navegador (si no la tiene, intercambia sin más) -->
            <button hx-get="elemento.php?estilo=innerHTML" hx-target="#zona-mod" hx-swap="innerHTML transition:true">transition:true</button>
            <!-- show:top: después de intercambiar, desplaza la PÁGINA para que se vea el principio del destino -->
            <button hx-get="elemento.php?estilo=innerHTML" hx-target="#zona" hx-swap="innerHTML show:top">show:top (sube a la zona del apartado 2)</button>
        </p>
        <div id="zona-mod" class="zona"><p>Zona de los modificadores.</p></div>

        <!-- scroll:bottom: desplaza el CONTENIDO del destino (que tiene barra de desplazamiento) hasta abajo -->
        <p><button hx-get="elemento.php?estilo=beforeend" hx-target="#registro" hx-swap="beforeend scroll:bottom">Añadir al
                registro (beforeend scroll:bottom)</button></p>
        <div id="registro" class="zona" style="max-height: 7rem; overflow-y: auto;">
            <p>Línea 1 del registro.</p><p>Línea 2 del registro.</p><p>Línea 3 del registro.</p>
        </div>
    </section>

    <h2>4. hx-select: quedarse con una parte de la respuesta</h2>
    <section>
        <!-- menu.php es una página COMPLETA. hx-select="#menu-del-dia" se queda solo con ese elemento.
             ignoreTitle:true: si la respuesta trae <title>, htmx cambia el título de ESTA página; así no lo hace. -->
        <button hx-get="menu.php" hx-target="#menu-aqui" hx-select="#menu-del-dia"
                hx-swap="innerHTML ignoreTitle:true">Traer solo el menú del día</button>
        <!-- Sin hx-select se coloca todo el <body> de menu.php (con su cabecera) y cambia el título de la pestaña -->
        <button class="secundario" hx-get="menu.php" hx-target="#menu-aqui">Sin hx-select (página entera)</button>
        <div id="menu-aqui" class="zona"></div>
    </section>

    <h2>5. hx-swap-oob: varios sitios con una sola respuesta</h2>
    <section>
        <!-- El <select> hace la petición al cambiar (su disparador por defecto es change) y envía su name=value.
             La respuesta trae el pedido (va a #pedido) y, además, elementos con hx-swap-oob="true" que htmx coloca
             por su id: la mesa de la cabecera (#mesa-actual) y el total (#total-mesa). Y uno con
             hx-swap-oob="beforeend:#historial" que AÑADE su contenido al final de la lista #historial. -->
        <label for="mesa">Mesa:</label>
        <select id="mesa" name="mesa" hx-get="mesa.php" hx-target="#pedido">
            <option value="">— elige —</option>
            <?php foreach (array_keys(MESAS) as $mesa): ?>
                <option value="<?= $mesa ?>">Mesa <?= $mesa ?></option>
            <?php endforeach; ?>
        </select>
        <div id="pedido" class="resultado"></div>
        <p>Total: <strong id="total-mesa"><?= euros(0) ?></strong></p>
        <p class="pequeno">Consultas hechas:</p>
        <ul id="historial" class="pequeno"></ul>
    </section>
</main>
</body>
</html>
