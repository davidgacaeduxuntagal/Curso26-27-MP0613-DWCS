<?php
/*
 * src/acciones.php — Una función por ruta de la API.
 * Todas reciben los datos y el {id} de la ruta (null si no tiene) y devuelven el array que se envía como JSON;
 * si algo va mal lanzan ErrorApi (404 si no existe el recurso, 400 si un parámetro no es válido).
 */
declare(strict_types=1);

// accionIndice: GET /api/v1 -> nombre del servicio, fecha de los datos y enlaces a las colecciones
function accionIndice(array $horarios, ?int $id): array
{
    return [
        'nome' => "API de horarios do bus urbano de {$horarios['concello']}",
        'version' => '1',
        'actualizado' => $horarios['actualizado'],
        'licencia' => $horarios['licencia'],
        'enlaces' => [
            'lineas' => '/api/v1/lineas',
            'paradas' => '/api/v1/paradas',
            'documentacion' => '/openapi.yaml',
            'web' => '/horarios.html',
        ],
    ];
}

// accionLineas: GET /api/v1/lineas -> {total, datos: [resumen de cada línea]}
function accionLineas(array $horarios, ?int $id): array
{
    $datos = array_map('resumenLinea', $horarios['lineas']);
    return ['total' => count($datos), 'datos' => $datos];
}

// accionLinea: GET /api/v1/lineas/{id} -> la línea con sus salidas de cada tipo de día (404 si no existe)
function accionLinea(array $horarios, ?int $id): array
{
    $linea = buscarLinea($horarios, (int) $id);
    if ($linea === null) {
        throw new ErrorApi(404, 'No encontrado', "No existe la línea $id");
    }
    $resumen = resumenLinea($linea);
    unset($resumen['enlace']);
    return $resumen + [
        'salidas' => $linea['salidas'],
        'enlaces' => ['paradas' => "/api/v1/lineas/$id/paradas"],
    ];
}

// TODO: accionParadasLinea: GET /api/v1/lineas/{id}/paradas -> las paradas de la línea en orden (404 si no existe)

// TODO: accionParadas: GET /api/v1/paradas?nome=texto -> búsqueda sin distinguir mayúsculas ni tildes (400 si el texto no vale)

// TODO: accionProximos: GET /api/v1/paradas/{id}/proximos?dia=&desde=&limite= -> próximos autobuses (404 parada, 400 parámetros)
