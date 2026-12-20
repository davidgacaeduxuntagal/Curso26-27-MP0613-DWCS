<?php
/*
 * 10-api-tiempo/tiempo-ciudad.php
 * GET tiempo-ciudad.php?ciudad=vigo — el fragmento HTML con el tiempo de una ciudad (para htmx).
 *
 *  - La ciudad tiene que estar en la lista blanca CIUDADES (nada de latitudes que lleguen del navegador).
 *  - Si Open-Meteo no responde, el fragmento es un mensaje de error con código 200. ¿Por qué no 502? Porque
 *    htmx 2 NO intercambia las respuestas 4xx / 5xx por defecto y el usuario no vería nada (se podría cambiar
 *    con responseHandling en <meta name="htmx-config">, como en el formulario con 422).
 *  - Si alguien la abre directamente (sin htmx), se le lleva a la página completa.
 */
declare(strict_types=1);

require __DIR__ . '/tiempo.php';
require __DIR__ . '/vistas.php';

$ciudad = ciudadPedida();

if (!esPeticionHtmx()) {
    header('Location: index.php' . ($ciudad !== null ? '?' . http_build_query(['ciudad' => $ciudad]) : ''), true, 303);
    exit;
}
if ($ciudad === null) {
    http_response_code(400);
    exit('Ciudad desconocida.');
}

echo vistaTiempo($ciudad);
