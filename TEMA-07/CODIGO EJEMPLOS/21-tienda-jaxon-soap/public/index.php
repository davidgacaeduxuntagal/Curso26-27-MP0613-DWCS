<?php
/*
 * public/index.php — Consulta de productos y stock de la tienda: una página con Jaxon (AJAX) que usa el servicio
 * web SOAP de la tienda (carpeta 20).
 *
 *  - Al cargar la página, la lista de familias sale del servicio (getFamilias).
 *  - Al elegir una familia, Jaxon llama a TiendaAjax::familia(), que pide al servicio los productos (getProductos)
 *    y devuelve la tabla.
 *  - El botón "Stock" de cada producto llama a TiendaAjax::stock() con la tienda elegida (getStock).
 *
 * Cómo probarlo (dos servidores: el servicio y esta página, cada uno en su puerto):
 *   1) en la carpeta 20-servicio-tienda:   php -S 127.0.0.1:8000 -t servidorSoap
 *   2) en esta carpeta:                    php -S 127.0.0.1:8001 -t public
 *   y abre http://127.0.0.1:8001. En las herramientas del navegador (pestaña Red) verás las peticiones AJAX a esta
 *   página; las peticiones SOAP no se ven: las hace el servidor (PHP), no el navegador.
 * Jaxon 5: los métodos de TiendaAjax no devuelven nada, escriben en $this->response (ver src/TiendaAjax.php). La
 * librería JavaScript (jaxon.core.js y chibi.js, de jaxon-js 5) se carga desde un CDN: hace falta conexión a
 * Internet en el navegador.
 */
declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../src/ClienteTienda.php';
require __DIR__ . '/../src/TiendaAjax.php';

use Jaxon\Jaxon;
use function Jaxon\jaxon;

$jaxon = jaxon();
$jaxon->register(Jaxon::CALLABLE_CLASS, TiendaAjax::class);   // en JavaScript: JaxonTiendaAjax.metodo(...)
try {
    if ($jaxon->canProcessRequest()) {
        $jaxon->processRequest();                             // petición AJAX: responde con JSON y termina
    }
} catch (Throwable $ex) {   // petición fabricada a mano: método que no existe o no se puede llamar, argumentos mal...
    error_log('Jaxon: ' . $ex->getMessage());                 // el detalle, al registro; al navegador, nada
    http_response_code(400);
    exit('Petición no válida.');
}

$familias = [];
$aviso = null;
try {
    $familias = ClienteTienda::familias();
} catch (RuntimeException $ex) {
    $aviso = $ex->getMessage();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Productos y stock de la tienda</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
<main>
    <h1>Productos y stock de la tienda</h1>
    <?php if ($aviso !== null): ?>
        <p class="error"><?= e($aviso) ?></p>
    <?php else: ?>
        <form id="consulta">
            <label>Familia
                <select id="familia">
                    <option value="">Elige una familia</option>
                    <?php foreach ($familias as $codigo): ?>
                        <option value="<?= e($codigo) ?>"><?= e($codigo) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label>Tienda
                <select id="tienda">
                    <?php foreach (ClienteTienda::TIENDAS as $id => $nombre): ?>
                        <option value="<?= $id ?>"><?= e($nombre) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
        </form>
        <div id="stock"></div>
        <div id="productos"><p>Elige una familia.</p></div>
        <p><small>Datos del servicio web SOAP de la tienda.</small></p>
    <?php endif; ?>
</main>
<script>
document.addEventListener('change', function (evento) {
    if (evento.target.id === 'familia') {
        JaxonTiendaAjax.familia(evento.target.value);
    }
});
document.addEventListener('click', function (evento) {
    const producto = evento.target.dataset.producto;           // los botones "Stock" de la tabla
    if (producto) {
        JaxonTiendaAjax.stock(producto, document.getElementById('tienda').value);
    }
});
</script>
<?php
echo $jaxon->getJs();                                          // la librería de Jaxon (desde el CDN)
echo $jaxon->getScript();                                      // la configuración y JaxonTiendaAjax
?>
</body>
</html>
