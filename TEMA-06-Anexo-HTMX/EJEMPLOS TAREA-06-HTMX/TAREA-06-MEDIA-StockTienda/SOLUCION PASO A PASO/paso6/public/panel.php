<?php
/*
 * >>> PASO 6 de 6 (ÚLTIMO): SOLUCIÓN COMPLETA <<<
 *
 * TAREA-06 MEDIA: Stock de la tienda con htmx
 *  public/panel.php: el panel de stock. Una visita normal devuelve la página entera; una petición de htmx (al
 *  cambiar un desplegable, con la cabecera HX-Request) devuelve SOLO el fragmento de la tabla, que htmx mete en
 *  #zona-stock. El mismo código (htmlZonaStock) escribe la tabla en los dos casos.
 */
// arranque: configuración, clases y sesión
require __DIR__ . '/../arranque.php';

// sin sesión, al login; con sesión, el usuario
$usuario = exigirUsuario();

// leer y validar el filtro: la tienda (por defecto, la primera) y la familia ('' = todas)
$tiendas = Stock::tiendas();
$tiendaId = isset($_GET['tienda']) ? leerId($_GET['tienda']) : (int) $tiendas[0]['id'];
$tienda = $tiendaId === null ? null : Stock::tienda($tiendaId);
$codFamilia = $_GET['familia'] ?? '';
$familia = is_string($codFamilia) && $codFamilia !== '' ? Stock::familia($codFamilia) : null;
if ($tienda === null || !is_string($codFamilia) || ($codFamilia !== '' && $familia === null)) {
    terminar(400, 'La tienda o la familia no son válidas.');
}
$productos = Stock::productos($tiendaId, $familia['cod'] ?? '');

// petición de htmx (al cambiar un desplegable): solo el fragmento de la tabla
header('Vary: HX-Request');            // la misma URL devuelve dos cosas distintas: que ninguna caché las mezcle
if (esPeticionHtmx()) {
    echo htmlZonaStock($tienda, $familia, $productos, $usuario);
    exit;
}

// el resumen de la tienda (unidades en total y productos agotados)
$resumen = Stock::resumen($tiendaId);
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stock de la tienda</title>
    <!-- configuración de htmx: también se intercambian las respuestas 422 (errores de validación); el resto de 4xx y 5xx, no -->
    <meta name="htmx-config" content='{"responseHandling":[{"code":"204","swap":false},{"code":"[23]..","swap":true},{"code":"422","swap":true},{"code":"[45]..","swap":false,"error":true}]}'>
    <link rel="stylesheet" href="estilos.css">
    <!-- cargar htmx desde la copia local de js/ (sin CDN) -->
    <!-- htmx 2.0.11 (https://htmx.org, licencia 0BSD) -->
    <script src="js/htmx.min.js"></script>
</head>

<!-- el token CSRF viaja en la cabecera X-CSRF-Token de TODAS las peticiones de htmx (hx-headers se hereda); los errores (403, 404...) se escriben en #aviso -->
<body hx-headers='<?= e(json_encode(['X-CSRF-Token' => Sesion::token()])) ?>'
      hx-on::before-request="document.getElementById('aviso').textContent = ''"
      hx-on::response-error="document.getElementById('aviso').textContent = event.detail.xhr.responseText">
<header class="barra">
    <h1>Stock de la tienda</h1>
    <!-- quién ha entrado (nombre y rol) y el botón Salir (formulario POST a logout.php) -->
    <div class="usuario">
        <span><?= e($usuario->nombre) ?> · rol: <?= e($usuario->rol) ?></span>
        <form method="post" action="logout.php">
            <!-- el token CSRF también en el formulario de Salir (no lo envía htmx) -->
            <input type="hidden" name="csrf" value="<?= e(Sesion::token()) ?>">
            <button>Salir</button>
        </form>
    </div>
</header>

<main>
    <!-- aquí se ven los errores de las peticiones de htmx (el texto de la respuesta, con textContent) -->
    <p id="aviso" class="aviso" role="alert"></p>

    <!-- htmx: al cambiar un desplegable, GET a panel.php con los dos campos del formulario; el fragmento va a #zona-stock y la URL de la barra se actualiza -->
    <form id="filtros" action="panel.php" method="get"
          hx-get="panel.php" hx-trigger="change" hx-target="#zona-stock" hx-replace-url="true">
        <label>Tienda
            <select id="filtro-tienda" name="tienda">
                <!-- una opción por tienda, con la elegida seleccionada -->
                <?php foreach ($tiendas as $t): ?>
                    <option value="<?= (int) $t['id'] ?>"<?= (int) $t['id'] === $tiendaId ? ' selected' : '' ?>><?= e($t['nombre']) ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <label>Familia
            <select id="filtro-familia" name="familia">
                <option value="">Todas</option>
                <!-- una opción por familia, con la elegida seleccionada -->
                <?php foreach (Stock::familias() as $f): ?>
                    <option value="<?= e($f['cod']) ?>"<?= $f['cod'] === ($familia['cod'] ?? '') ? ' selected' : '' ?>><?= e($f['nombre']) ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <!-- el botón solo hace falta sin JavaScript (con htmx basta con cambiar el desplegable) -->
        <noscript><button>Ver</button></noscript>
    </form>

    <!-- el resumen se recarga solo (GET a resumen.php con la tienda elegida) cuando llega el evento stockCambiado o cambia la tienda -->
    <section id="resumen" class="resumen"
             hx-get="resumen.php" hx-trigger="stockCambiado from:body, change from:#filtro-tienda" hx-include="#filtro-tienda">
        <?= htmlResumen($tienda, $resumen) ?>
    </section>

    <div id="zona-stock">
        <!-- la tabla de stock (la misma función que escribe el fragmento que pide htmx) -->
        <?= htmlZonaStock($tienda, $familia, $productos, $usuario) ?>
    </div>
    <!-- sin JavaScript se puede consultar, pero no editar -->
    <noscript><p>Para cambiar las unidades hace falta tener activado JavaScript.</p></noscript>
</main>
</body>

</html>
