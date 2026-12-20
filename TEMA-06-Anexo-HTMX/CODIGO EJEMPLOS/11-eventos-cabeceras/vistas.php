<?php
/*
 * 11-eventos-cabeceras/vistas.php
 * Funciones de vista: la cesta, el contador, la tabla de productos, la confirmación del pedido y la página.
 * La página completa y las respuestas a htmx usan las mismas funciones.
 */
declare(strict_types=1);

/** Número de unidades de la cesta (contenido de <span id="contador">). */
function vistaContador(): string
{
    return (string) unidadesEnCesta();
}

/** Contenido de <aside id="cesta">. */
function vistaCesta(): string
{
    $lineas = '';
    $total = 0.0;
    foreach (cesta() as $id => $unidades) {
        $p = producto($id);
        if ($p === null) {
            continue;                                  // un producto que ya no existe
        }
        $subtotal = $unidades * (float) $p['pvp'];
        $total += $subtotal;
        // hx-delete: los parámetros de DELETE van en la URL (htmx 2: methodsThatUseUrlParams = get, delete),
        // por eso el id ya está en quitar.php?id=...  El servidor responde 204 + HX-Trigger: carritoCambiado.
        $lineas .= '<li>' . e($p['nombre']) . ' × ' . $unidades . ' = ' . e(euros($subtotal))
            . ' <button class="secundario" hx-delete="quitar.php?id=' . $id . '" hx-swap="none">Quitar</button></li>';
    }
    $cupon = $_SESSION['cupon'] ?? null;
    $descuento = $cupon !== null ? $total * CUPONES[$cupon] / 100 : 0.0;
    ob_start();
    ?>
    <h2>Cesta</h2>
    <!-- Aquí escribe el servidor los errores con HX-Retarget: #error-cesta + HX-Reswap: innerHTML -->
    <div id="error-cesta" class="error"></div>
    <?php if ($lineas === ''): ?>
        <p class="nota">La cesta está vacía.</p>
    <?php else: ?>
        <ul class="cesta"><?= $lineas ?></ul>
        <?php if ($cupon !== null): ?>
            <p>Cupón <?= e($cupon) ?>: −<?= e(euros($descuento)) ?></p>
        <?php endif; ?>
        <p><strong>Total: <?= e(euros($total - $descuento)) ?></strong></p>
        <!-- hx-post + hx-swap="none": la respuesta es HX-Location (o un error con HX-Retarget) -->
        <button hx-post="pedido.php" hx-swap="none">Finalizar compra</button>
        <!-- hx-confirm pide confirmación con confirm(); la respuesta HX-Refresh: true recarga la página entera -->
        <button class="secundario" hx-post="vaciar.php" hx-confirm="¿Vaciar la cesta?">Vaciar (HX-Refresh)</button>
    <?php endif; ?>
    <!-- Cupón: un 422 no se intercambia en htmx 2, pero js/eventos.js lo permite en htmx:beforeSwap -->
    <form hx-post="cupon.php" hx-target="#resultado-cupon">
        <label>Cupón: <input name="codigo" size="10" required></label>
        <button class="secundario">Aplicar</button>
        <div id="resultado-cupon"></div>
    </form>
    <?php
    return (string) ob_get_clean();
}

/** Tabla de productos con los botones Ver (diálogo) y Añadir. */
function vistaProductos(array $productos): string
{
    ob_start();
    ?>
    <table>
        <thead><tr><th>Producto</th><th class="numero">PVP</th><th class="numero">Stock</th><th></th></tr></thead>
        <tbody>
        <?php foreach ($productos as $p): ?>
            <tr>
                <td><?= e($p['nombre']) ?></td>
                <td class="numero"><?= e(euros((float) $p['pvp'])) ?></td>
                <td class="numero"><?= e($p['stock']) ?></td>
                <td>
                    <!-- El detalle va a #detalle, dentro del <dialog>; el dialog se abre con hx-on::after-swap -->
                    <button class="secundario" hx-get="detalle.php?id=<?= e($p['id']) ?>" hx-target="#detalle">Ver</button>
                    <!-- hx-vals añade id a la petición; hx-swap="none": la respuesta es un 204 con HX-Trigger -->
                    <button hx-post="anadir.php" hx-vals='{"id": <?= (int) $p['id'] ?>}' hx-swap="none">Añadir</button>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    <?php
    return (string) ob_get_clean();
}

/** Contenido de #principal tras finalizar la compra (lo pide htmx por HX-Location). */
function vistaConfirmacion(): string
{
    $pedido = $_SESSION['ultimo_pedido'] ?? null;
    if ($pedido === null) {
        return '<p class="aviso">No hay ningún pedido.</p><p><a href="index.php">Volver a la tienda</a></p>';
    }
    return '<div class="mensaje-ok"><h2>Pedido nº ' . e($pedido['numero']) . ' recibido</h2><p>' . e($pedido['unidades'])
        . ' unidades, total ' . e(euros($pedido['total'])) . '.</p></div>'
        . '<p><a href="index.php">Volver a la tienda</a> (la dirección del navegador ha cambiado a confirmacion.php:'
        . ' HX-Location hace una petición de htmx y además guarda la URL en el historial).</p>';
}

/** Página completa; $principal es el contenido de <main id="principal">. */
function vistaPagina(string $principal): string
{
    $csrf = e(tokenCsrf());
    $contador = vistaContador();
    $cesta = vistaCesta();
    return <<<HTML
        <!DOCTYPE html>
        <html lang="es">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <!-- El token CSRF se deja en un <meta>; js/eventos.js lo añade a cada petición (htmx:configRequest) -->
            <meta name="csrf-token" content="$csrf">
            <title>Cesta de la tienda: eventos y cabeceras de htmx</title>
            <link rel="stylesheet" href="estilos.css">
            <!-- htmx 2.0.11 (https://htmx.org, licencia 0BSD) -->
            <script src="js/htmx.min.js"></script>
            <script src="js/eventos.js"></script>
        </head>
        <body>
        <header class="barra">
            <h1>Tienda (eventos y cabeceras de htmx)</h1>
            <!-- Se actualiza solo cuando el servidor lanza el evento carritoCambiado (cabecera HX-Trigger):
                 "from:body" = escuchar el evento en <body>, adonde sube desde el botón que hizo la petición -->
            <span>Cesta: <span id="contador" hx-get="contador.php" hx-trigger="carritoCambiado from:body">$contador</span> unidades</span>
        </header>
        <nav class="menu">
            <a href="index.php">Productos</a>
            <!-- La API de JavaScript de htmx desde hx-on (sin hx-get): htmx.ajax() hace una petición como la de un
                 atributo; htmx.trigger() lanza un evento, igual que la cabecera HX-Trigger -->
            <button class="secundario" hx-on:click="htmx.ajax('GET', 'cesta.php', '#cesta')">Recargar la cesta (htmx.ajax)</button>
            <button class="secundario" hx-on:click="htmx.trigger(document.body, 'carritoCambiado')">Lanzar carritoCambiado (htmx.trigger)</button>
            <button class="secundario" hx-get="fallo.php" hx-swap="none">Provocar un error 500</button>
        </nav>
        <div class="tienda">
            <main id="principal">
            $principal
            </main>
            <!-- La cesta se vuelve a pedir con cada carritoCambiado; hx-on::after-swap la resalta un momento -->
            <aside id="cesta" class="caja"
                   hx-get="cesta.php" hx-trigger="carritoCambiado from:body"
                   hx-on::after-swap="this.classList.add('resaltado'); setTimeout(() => this.classList.remove('resaltado'), 600)">
            $cesta
            </aside>
        </div>
        <!-- Diálogo del detalle: htmx coloca la respuesta en #detalle y el evento htmx:afterSwap SUBE desde
             #detalle hasta el <dialog>, que lo escucha y se abre. (Ponerlo en el botón "Ver" no serviría: el
             evento se lanza en el destino, no en el botón.) -->
        <dialog id="dialogo" hx-on::after-swap="if (!this.open) this.showModal()">
            <div id="detalle"></div>
            <form method="dialog"><button>Cerrar</button></form>
        </dialog>
        <div id="avisos" role="status" hidden></div>
        </body>
        </html>
        HTML;
}
