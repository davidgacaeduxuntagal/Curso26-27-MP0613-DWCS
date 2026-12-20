<?php
/*
 * 11-eventos-cabeceras/fallo.php
 * GET: responde siempre con un error 500 (simulado) para ver el evento htmx:responseError en js/eventos.js.
 * En un error de verdad, el detalle técnico iría al log (error_log) y al navegador, solo un mensaje general.
 */
declare(strict_types=1);

http_response_code(500);
echo 'Error simulado del servidor.';
