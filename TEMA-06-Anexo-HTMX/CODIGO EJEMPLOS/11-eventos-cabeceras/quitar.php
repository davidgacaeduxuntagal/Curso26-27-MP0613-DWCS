<?php
/*
 * 11-eventos-cabeceras/quitar.php
 * DELETE quitar.php?id=N: quita el producto de la cesta.
 *  - htmx 2 envía los parámetros de DELETE en la URL (como en GET): se leen de $_GET.
 *  - Responde 204 + HX-Trigger: carritoCambiado — la forma sencilla de la cabecera: solo el nombre del evento
 *    (se pueden poner varios separados por comas), sin datos.
 */
declare(strict_types=1);

require __DIR__ . '/funciones.php';

exigirCambio('DELETE');

$id = idProducto($_GET);
if ($id === null) {
    http_response_code(422);
    exit('Producto no válido.');
}
$cesta = cesta();
unset($cesta[$id]);                    // si no estaba, no pasa nada
$_SESSION['cesta'] = $cesta;

http_response_code(204);
header('HX-Trigger: carritoCambiado');
