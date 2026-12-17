<?php
/*
 * 11-eventos-cabeceras/anadir.php
 * POST id=N: añade una unidad del producto a la cesta (la de la sesión).
 *
 *  - Bien: 204 (nada que intercambiar: el botón tiene hx-swap="none") + la cabecera
 *        HX-Trigger: {"carritoCambiado":{"unidades":3},"aviso":{"texto":"A\u00f1adido: ..."}}
 *    htmx lanza los dos eventos en el botón; suben hasta <body>, donde los oyen el contador y la cesta
 *    (hx-trigger="carritoCambiado from:body") y js/eventos.js (document.addEventListener('aviso', ...)).
 *  - Mal (producto que no existe o sin stock): el mensaje de error se lleva a OTRO sitio con
 *        HX-Retarget: #error-cesta   (en vez del destino del botón)
 *        HX-Reswap: innerHTML        (en vez de su hx-swap="none")
 *    con código 200: htmx 2 no intercambia las respuestas 4xx, y entonces HX-Retarget no serviría de nada.
 */
declare(strict_types=1);

require __DIR__ . '/funciones.php';

exigirCambio('POST');

/** Responde con un error que htmx colocará en #error-cesta. */
function errorEnCesta(string $mensaje): never
{
    header('HX-Retarget: #error-cesta');
    header('HX-Reswap: innerHTML');
    exit(e($mensaje));
}

$id = idProducto($_POST);
try {
    $producto = $id === null ? null : producto($id);
} catch (PDOException $ex) {
    error_log('anadir.php: ' . $ex->getMessage());
    errorEnCesta('No se puede conectar con la base de datos.');
}
if ($producto === null) {
    errorEnCesta('Ese producto no existe.');
}

$cesta = cesta();
$enCesta = $cesta[$id] ?? 0;
if ($enCesta + 1 > (int) $producto['stock']) {
    errorEnCesta("No quedan más unidades de {$producto['nombre']} (stock: {$producto['stock']}).");
}
$cesta[$id] = $enCesta + 1;
$_SESSION['cesta'] = $cesta;

http_response_code(204);
lanzarEventos([
    'carritoCambiado' => ['unidades' => unidadesEnCesta()],
    'aviso' => ['texto' => "Añadido: {$producto['nombre']}"],
]);
