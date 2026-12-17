<?php
/*
 * 11-eventos-cabeceras/confirmacion.php
 * GET: confirmación del último pedido. La pide htmx por la cabecera HX-Location de pedido.php (solo el
 * contenido de #principal). Como HX-Location también cambia la URL del navegador a confirmacion.php, si se
 * recarga la página (o se vuelve a ella con el historial) hay que devolver la página ENTERA: por eso el mismo
 * fichero responde las dos cosas según HX-Request (y HX-History-Restore-Request), con Vary: HX-Request.
 */
declare(strict_types=1);

require __DIR__ . '/funciones.php';
require __DIR__ . '/vistas.php';

header('Vary: HX-Request');
if (esPeticionHtmx()) {
    echo vistaConfirmacion();
    exit;
}
try {
    echo vistaPagina(vistaConfirmacion());
} catch (PDOException $ex) {
    error_log('confirmacion.php: ' . $ex->getMessage());
    http_response_code(500);
    echo 'No se puede conectar con la base de datos.';
}
