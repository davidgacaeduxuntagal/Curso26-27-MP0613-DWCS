<?php
/*
 * >>> PASO 4 de 4 (ÚLTIMO): SOLUCIÓN COMPLETA <<<
 *
 * TAREA-07 BÁSICA: API de horarios del bus urbano (datos abiertos, solo lectura)
 *  - Único punto de entrada (controlador frontal): todas las peticiones llegan aquí y una tabla
 *    "expresión regular de la ruta => acción" decide qué función de src/acciones.php responde.
 *  - Respuestas JSON; los errores se lanzan como ErrorApi y se responden como application/problem+json.
 *  - Arrancar (desde la carpeta de la solución):   php -S localhost:8000 -t public public/index.php
 *    y abrir http://localhost:8000/api/v1/lineas o la página http://localhost:8000/horarios.html
 */
declare(strict_types=1);

// con php -S, dejar que sirva tal cual los ficheros que existen (horarios.html, horarios.js, estilos.css, openapi.yaml)
if (PHP_SAPI === 'cli-server' && is_file($_SERVER['DOCUMENT_ROOT'] . parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH))) {
    return false;
}

// cargar la configuración y las funciones; los avisos de PHP se convierten en excepciones (una API no mezcla avisos con el JSON)
require_once __DIR__ . '/../src/config.php';
require_once __DIR__ . '/../src/http.php';
require_once __DIR__ . '/../src/horarios.php';
require_once __DIR__ . '/../src/acciones.php';

set_error_handler(function (int $nivel, string $mensaje, string $fichero, int $linea): bool {
    throw new ErrorException($mensaje, 0, $nivel, $fichero, $linea);
});

// tabla de rutas: expresión regular de la ruta => acción ({id} solo admite cifras)
$rutas = [
    '#^/(api/v1)?$#' => 'accionIndice',
    '#^/api/v1/lineas$#' => 'accionLineas',
    '#^/api/v1/lineas/(?P<id>\d+)$#' => 'accionLinea',
    // rutas de las paradas: las de una línea, la búsqueda por nombre y los próximos autobuses
    '#^/api/v1/lineas/(?P<id>\d+)/paradas$#' => 'accionParadasLinea',
    '#^/api/v1/paradas$#' => 'accionParadas',
    '#^/api/v1/paradas/(?P<id>\d+)/proximos$#' => 'accionProximos',
];

// buscar la ruta y responder: 404 si no existe, 405 + Allow si el método no se admite, ErrorApi -> problem+json y 500 sin detalles
$metodo = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$ruta = rutaPedida();
try {
    $accion = null;
    $id = null;
    foreach ($rutas as $patron => $funcion) {
        if (preg_match($patron, $ruta, $partes)) {
            $accion = $funcion;
            $id = isset($partes['id']) ? (int) $partes['id'] : null;
            break;
        }
    }
    if ($accion === null) {
        throw new ErrorApi(404, 'No encontrado', "No existe la ruta $ruta");
    }
    // OPTIONS (también la "comprobación previa" CORS del navegador): qué métodos se admiten, sin ejecutar la acción
    if ($metodo === 'OPTIONS') {
        responder(204, null, [
            'Allow' => implode(', ', METODOS),
            'Access-Control-Allow-Methods' => implode(', ', METODOS),
            'Access-Control-Allow-Headers' => 'Accept',
            'Access-Control-Max-Age' => '86400',
        ]);
        return;
    }
    if (!in_array($metodo, METODOS, true)) {
        throw new ErrorApi(405, 'Método no permitido', "La API es de solo lectura: $metodo no se admite en $ruta",
            [], ['Allow' => implode(', ', METODOS)]);
    }

    $datos = $accion(cargarHorarios(FICHERO_DATOS), $id);
    $cabeceras = [];
    // Cache-Control: los horarios cambian poco; los próximos autobuses dependen de la hora
    $segundos = $accion === 'accionProximos' ? CACHE_PROXIMOS : CACHE_DATOS;
    $cabeceras['Cache-Control'] = "public, max-age=$segundos";
    responder(200, $datos, $cabeceras);
} catch (ErrorApi $e) {
    responderError($e);
} catch (Throwable $e) {
    error_log('API de horarios: ' . $e);              // el detalle, solo en el registro del servidor
    responderError(new ErrorApi(500, 'Error interno', 'No se pueden consultar los horarios: inténtalo más tarde'));
}
