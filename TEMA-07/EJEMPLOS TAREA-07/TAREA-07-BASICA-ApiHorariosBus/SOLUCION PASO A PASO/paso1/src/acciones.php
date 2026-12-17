<?php
/*
 * src/acciones.php — Una función por ruta de la API.
 * Todas reciben los datos y el {id} de la ruta (null si no tiene) y devuelven el array que se envía como JSON;
 * si algo va mal lanzan ErrorApi (404 si no existe el recurso, 400 si un parámetro no es válido).
 */
declare(strict_types=1);

// TODO: accionIndice: GET /api/v1 -> nombre del servicio, fecha de los datos y enlaces a las colecciones

// TODO: accionLineas: GET /api/v1/lineas -> {total, datos: [resumen de cada línea]}

// TODO: accionLinea: GET /api/v1/lineas/{id} -> la línea con sus salidas de cada tipo de día (404 si no existe)

// TODO: accionParadasLinea: GET /api/v1/lineas/{id}/paradas -> las paradas de la línea en orden (404 si no existe)

// TODO: accionParadas: GET /api/v1/paradas?nome=texto -> búsqueda sin distinguir mayúsculas ni tildes (400 si el texto no vale)

// TODO: accionProximos: GET /api/v1/paradas/{id}/proximos?dia=&desde=&limite= -> próximos autobuses (404 parada, 400 parámetros)
