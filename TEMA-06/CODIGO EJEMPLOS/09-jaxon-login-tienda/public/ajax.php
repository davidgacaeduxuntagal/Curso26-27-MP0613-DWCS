<?php
/*
 * 09-jaxon-login-tienda/public/ajax.php
 * Solo procesa las peticiones AJAX de Jaxon (core.request.uri = 'ajax.php' en defs.php). No escribe ninguna página.
 */
declare(strict_types=1);

$jaxon = require __DIR__ . '/../defs.php';

try {
    if ($jaxon->canProcessRequest()) {
        $jaxon->processRequest();      // ejecuta vUsuario(), envía la respuesta JSON y termina
    }
} catch (Throwable $ex) {              // función que no existe, parámetros de otro tipo...
    error_log('Jaxon: ' . $ex->getMessage());   // el detalle va al log; al navegador, nada de rutas ni código
    http_response_code(400);
    exit('Petición no válida.');
}

// Si alguien abre ajax.php en el navegador, no hay nada que hacer
http_response_code(400);
header('Content-Type: text/plain; charset=UTF-8');
echo 'Esta dirección solo atiende peticiones de Jaxon.';
