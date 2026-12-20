<?php
/*
 * 11-eventos-cabeceras/cesta.php
 * GET: el contenido de <aside id="cesta">. Lo pide la propia cesta cuando oye el evento carritoCambiado
 * (hx-trigger="carritoCambiado from:body") y el botón que usa htmx.ajax('GET', 'cesta.php', '#cesta').
 */
declare(strict_types=1);

require __DIR__ . '/funciones.php';
require __DIR__ . '/vistas.php';

session_write_close();          // solo se lee la sesión: se libera enseguida
try {
    echo vistaCesta();
} catch (PDOException $ex) {
    error_log('cesta.php: ' . $ex->getMessage());
    http_response_code(500);
    echo 'No se puede conectar con la base de datos.';
}
