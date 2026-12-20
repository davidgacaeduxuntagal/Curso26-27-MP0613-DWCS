<?php
/*
 * 05-busqueda-tienda/productos.php
 * Búsqueda "activa" en los productos de la tienda (base de datos proyecto): la tabla se filtra mientras se
 * escribe, sin recargar la página. Un solo PHP para todo:
 *   - petición normal (abrir la página, un enlace, la búsqueda sin JavaScript, recargar con F5): la PÁGINA entera;
 *   - petición de htmx (HX-Request: true): solo las FILAS de la tabla y, fuera de banda, el número de resultados.
 *
 * Historial: hx-push-url="true" cambia la URL de la barra (productos.php?q=sony&familia=TV) en cada búsqueda.
 * Esa URL se puede copiar o recargar: llega sin HX-Request y se devuelve la página completa, ya filtrada.
 * Al volver atrás, htmx restaura la página desde su copia en sessionStorage; si no la tiene, la pide con
 * HX-Request: true Y HX-History-Restore-Request: true: ahí hay que devolver la página entera (esPeticionHtmx()
 * lo tiene en cuenta). Vary: HX-Request avisa a las cachés de que esta URL devuelve dos cosas distintas.
 *
 * Necesita la base de datos "proyecto" (scripts de ../datos).
 * Cómo probarlo: en la carpeta CODIGO EJEMPLOS, php -S localhost:8000
 * y abre http://localhost:8000/05-busqueda-tienda/productos.php
 * F12 > Red: una petición cuando dejas de escribir 300 ms (no una por tecla); la respuesta son filas <tr>.
 * Prueba también a desactivar JavaScript: el botón "Buscar" envía el formulario de la forma de siempre.
 *
 * Con Jaxon / fetch: en los apuntes de Jaxon, productos.php devolvía JSON y el JavaScript construía la tabla;
 * aquí el PHP devuelve directamente las filas.
 */
declare(strict_types=1);

require __DIR__ . '/funciones.php';

header('Vary: HX-Request');

$q = mb_substr(parametro('q'), 0, 50);
$familia = parametro('familia');
$aviso = '';
try {
    $familias = familias();
    if ($familia !== '' && !isset($familias[$familia])) {     // familia inventada (o manipulada): se ignora
        $aviso = 'Esa familia no existe: se muestran todas.';
        $familia = '';
    }
    $productos = buscarProductos($q, $familia);
} catch (PDOException $ex) {
    error_log('productos.php: ' . $ex->getMessage());          // el detalle, al log; al usuario, un mensaje
    $familias = [];
    $productos = [];
    $aviso = 'No se puede conectar con la base de datos. Inténtalo más tarde.';
}

if (esPeticionHtmx()) {
    // Las filas van al destino (#filas). El resto, por su id (hx-swap-oob): el número de resultados y el aviso.
    echo pintarFilas($productos);
    echo '<span id="num-resultados" hx-swap-oob="true">', textoResultados(count($productos)), '</span>';
    echo '<p id="aviso" class="aviso-error" hx-swap-oob="true">', e($aviso), '</p>';
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buscar productos</title>
    <link rel="stylesheet" href="estilos.css">
    <!-- htmx 2.0.11 (https://htmx.org, licencia 0BSD) -->
    <script src="js/htmx.min.js"></script>
</head>
<body>
<header class="cabecera"><strong>Tienda · buscar productos</strong></header>
<main>
    <h1>Productos de la tienda</h1>
    <!-- Sin JavaScript, el formulario se envía normalmente (GET a productos.php) y llega la página entera.
         Con htmx, el <form> no tiene hx-get: lo tienen sus campos. hx-target, hx-indicator y hx-push-url se
         escriben una vez en el <form> y los campos los HEREDAN. -->
    <form action="productos.php" method="get" hx-target="#filas" hx-indicator="#buscando" hx-push-url="true">
        <label for="q">Buscar:</label>
        <!-- input changed delay:300ms: al escribir (también al pegar o borrar con el ratón), si cambia el valor,
             300 ms después de la última tecla. search: el evento del cuadro de búsqueda al pulsar Intro o la X.
             En un GET, htmx NO añade el resto del formulario: hx-include="#familia" envía también la familia. -->
        <input type="search" id="q" name="q" value="<?= e($q) ?>" placeholder="nombre o código"
               autocomplete="off" maxlength="50"
               hx-get="productos.php" hx-trigger="input changed delay:300ms, search" hx-include="#familia">
        <label for="familia">Familia:</label>
        <!-- El <select> pide al cambiar (disparador por defecto) e incluye el texto buscado -->
        <select id="familia" name="familia" hx-get="productos.php" hx-include="#q">
            <option value="">Todas</option>
            <?php foreach ($familias as $cod => $nombre): ?>
                <option value="<?= e($cod) ?>"<?= $cod === $familia ? ' selected' : '' ?>><?= e($nombre) ?></option>
            <?php endforeach; ?>
        </select>
        <button>Buscar</button>
        <span id="buscando" class="htmx-indicator cargando">Buscando…</span>
    </form>
    <p id="aviso" class="aviso-error"><?= e($aviso) ?></p>
    <p><span id="num-resultados"><?= textoResultados(count($productos)) ?></span></p>
    <table>
        <thead>
        <tr><th class="numero">Id</th><th>Nombre</th><th>Código</th><th>Familia</th><th class="numero">PVP</th></tr>
        </thead>
        <tbody id="filas">
        <?= pintarFilas($productos) ?>
        </tbody>
    </table>
</main>
</body>
</html>
