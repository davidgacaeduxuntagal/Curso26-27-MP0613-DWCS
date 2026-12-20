<?php
/*
 * 12-valoraciones/listado.php
 * Valorar los productos de la tienda con estrellas, con htmx (el ejercicio resuelto de Jaxon:
 * 13-tarea-valoraciones). Solo con sesión.
 *
 *  - Cada estrella es un botón con hx-post="votar.php" y hx-vals='{"producto": 3, "puntos": 4}'.
 *  - La respuesta de votar.php trae las estrellas del producto (sustituyen al <div class="estrellas">) y,
 *    FUERA DE BANDA (hx-swap-oob), la media del producto (#media-3) y el contador de la cabecera (#mis-votos):
 *    tres sitios de la página con una sola petición.
 *  - El usuario que vota sale de la sesión, nunca de la petición.
 *  - CSRF: hx-headers en el <body>; todas las peticiones de htmx de la página llevan X-CSRF-Token.
 *  - hx-on::response-error en el <body>: si votar.php responde 4xx / 5xx (htmx 2 no lo intercambia), se
 *    muestra el texto con alert(), como hacía $resp->alert('...') en el ejemplo de Jaxon.
 *
 * Con Jaxon: botón → envVoto(id) (votar.js) → jaxon_miVoto(id, puntos) → call('votoValido', {pro: id}) →
 * jaxon_pintarEstrellas(id) → assign('votos_id', 'innerHTML', ...): dos viajes y un fichero de JavaScript.
 * Con htmx: un viaje, sin JavaScript propio.
 *
 * Cómo probarlo: en la carpeta CODIGO EJEMPLOS, php -S localhost:8000
 * y abre http://localhost:8000/12-valoraciones/login.php
 * F12 → Red: cada clic en una estrella es un POST votar.php (producto=3&puntos=4); en su respuesta verás el
 * <div class="estrellas"> y los dos <span ... hx-swap-oob="true">.
 */
declare(strict_types=1);

require __DIR__ . '/funciones.php';
require __DIR__ . '/modelo.php';
require __DIR__ . '/vistas.php';

$usuario = exigirSesion();
try {
    $productos = productosConValoracion($usuario);
    $misVotos = contarMisVotos($usuario);
} catch (PDOException $ex) {
    error_log('listado.php: ' . $ex->getMessage());
    http_response_code(500);
    exit('No se puede conectar con la base de datos (¿has cargado sql/votos.sql?).');
}

$cabecera = e(json_encode(['X-CSRF-Token' => tokenCsrf()], JSON_THROW_ON_ERROR));
echo vistaInicioPagina('Valoraciones de productos (htmx)',
    " hx-headers='$cabecera' hx-on::response-error=\"alert(event.detail.xhr.responseText)\"");
?>
<header class="menu">
    <strong><?= e($usuario) ?></strong> · <?= vistaMisVotos($misVotos) ?>
    <form action="cerrar.php" method="post" hx-post="cerrar.php">
        <input type="hidden" name="_csrf" value="<?= e(tokenCsrf()) ?>">
        <button class="secundario">Salir</button>
    </form>
</header>
<h1>Productos online</h1>
<table>
    <thead><tr><th class="numero">Código</th><th>Nombre</th><th>Valoración</th><th>Tu voto</th></tr></thead>
    <tbody>
    <?php foreach ($productos as $v): ?>
        <tr>
            <td class="numero"><?= $v['id'] ?></td>
            <td><?= e($v['nombre']) ?></td>
            <td><?= vistaMedia($v) ?></td>
            <td><?= vistaEstrellas($v) ?></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
</body>
</html>
