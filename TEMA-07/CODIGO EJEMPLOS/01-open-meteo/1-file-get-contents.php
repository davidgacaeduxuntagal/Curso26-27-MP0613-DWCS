<?php
/*
 * 01-open-meteo/1-file-get-contents.php
 *  El tiempo en Vigo con la API de Open-Meteo, como en la unidad anterior (file_get_contents + json_decode),
 *  pero mirándolo ahora como lo que es: una llamada a una API REST. Se ve la URL (recurso + parámetros), el
 *  código de estado y las cabeceras de la respuesta, y qué pasa cuando la API responde con un error.
 *
 *  Ejecutar:  php 1-file-get-contents.php      (o abrirlo en el navegador: http://localhost/.../1-file-get-contents.php)
 *  Necesita Internet. Sin red avisa y enseña la respuesta guardada en datos/respuesta-open-meteo.json.
 *  Open-Meteo es gratuita para uso no comercial y no pide clave: https://open-meteo.com/en/docs
 */
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    header('Content-Type: text/plain; charset=utf-8');           // la salida es texto, también en el navegador
}

// 1) La URL: el recurso (/v1/forecast) y los parámetros de la consulta. http_build_query codifica cada valor
//    (la "/" de Europe/Madrid pasa a ser %2F) y los une con &.
$parametros = [
    'latitude' => 42.2406,
    'longitude' => -8.7207,
    'current' => 'temperature_2m,relative_humidity_2m,wind_speed_10m,weather_code',
    'timezone' => 'Europe/Madrid',
];
$url = 'https://api.open-meteo.com/v1/forecast?' . http_build_query($parametros);
echo "GET $url\n\n";

// 2) La petición. Con la opción ignore_errors, file_get_contents devuelve el cuerpo también cuando la API
//    responde con un 4xx o un 5xx (sin ella devuelve false y un aviso "failed to open stream").
$contexto = stream_context_create(['http' => [
    'method' => 'GET',
    'header' => "Accept: application/json\r\nUser-Agent: MP0613-ejemplos/1.0\r\n",
    'timeout' => 10,
    'ignore_errors' => true,
]]);
$cuerpo = @file_get_contents($url, false, $contexto);          // @: el fallo de red lo tratamos nosotros
if ($cuerpo === false) {
    echo "No se puede conectar con Open-Meteo (¿hay conexión a Internet?).\n";
    echo "Así es una respuesta real, guardada en datos/respuesta-open-meteo.json:\n\n";
    echo file_get_contents(__DIR__ . '/datos/respuesta-open-meteo.json');
    exit(1);
}

// 3) Las cabeceras de la respuesta: la primera línea trae el código de estado ("HTTP/1.1 200 OK").
//    Desde PHP 8.4 se leen con http_get_last_response_headers(); antes, con la variable "mágica"
//    $http_response_header que crea file_get_contents (obsoleta desde PHP 8.5: aquí se lee con
//    get_defined_vars() para que el ejemplo funcione en todas las versiones sin avisos).
$cabeceras = function_exists('http_get_last_response_headers') ? http_get_last_response_headers() : get_defined_vars()['http_response_header'];
preg_match('#^HTTP/\S+\s+(\d{3})#', $cabeceras[0], $m);
$estado = (int) $m[1];
echo "Código de estado: $estado\n";
foreach ($cabeceras as $linea) {
    if (preg_match('/^(Content-Type|X-RateLimit-Limit|X-RateLimit-Remaining):/i', $linea)) {
        echo "  $linea\n";                                      // el tipo del cuerpo y el límite de peticiones
    }
}

// 4) El cuerpo es JSON: json_decode con JSON_THROW_ON_ERROR (si no es JSON válido, excepción en vez de null)
$datos = json_decode($cuerpo, true, 512, JSON_THROW_ON_ERROR);
if ($estado !== 200) {                                          // Open-Meteo explica el error en "reason"
    echo "La API ha respondido con un error: {$datos['reason']}\n";
    exit(1);
}
$actual = $datos['current'];
$unidades = $datos['current_units'];
printf("\nVigo, %s\n", str_replace('T', ' a las ', $actual['time']));
printf("  Temperatura: %.1f %s\n", $actual['temperature_2m'], $unidades['temperature_2m']);
printf("  Humedad:     %d %s\n", $actual['relative_humidity_2m'], $unidades['relative_humidity_2m']);
printf("  Viento:      %.1f %s\n", $actual['wind_speed_10m'], $unidades['wind_speed_10m']);

// 5) La misma API con un parámetro imposible: la latitud 200 no existe -> 400 Bad Request y un JSON que
//    explica el motivo. Es un error DEL CLIENTE (4xx): repetir la misma petición no lo arregla.
$malo = @file_get_contents('https://api.open-meteo.com/v1/forecast?latitude=200&longitude=-8.72&current=temperature_2m', false, $contexto);
$cabeceras = function_exists('http_get_last_response_headers') ? http_get_last_response_headers() : get_defined_vars()['http_response_header'];
echo "\nCon latitude=200: {$cabeceras[0]}\n";                     // HTTP/1.1 400 Bad Request
echo '  Motivo: ' . (json_decode((string) $malo, true)['reason'] ?? '(sin respuesta)') . "\n";
