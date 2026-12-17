<?php
/*
 * 11-jaxon-api-tiempo/tiempo.php
 * Funciones para pedir el tiempo a la API web de Open-Meteo desde PHP (las mismas de 06-api-web-open-meteo;
 * las usa la función de Jaxon de public/index.php).
 *
 * Una API web es un servicio pensado para que lo use un PROGRAMA, no una persona: se le pide algo con una URL
 * (con parámetros, como un formulario GET) y contesta con datos, casi siempre en JSON. Open-Meteo ofrece
 * previsiones meteorológicas libres: no hace falta registrarse ni usar una clave (para uso no comercial).
 * En la unidad siguiente se estudian las APIs web a fondo.
 *
 *  - file_get_contents() admite una URL https:// (necesita allow_url_fopen = On y la extensión openssl,
 *    activas en XAMPP). Con stream_context_create() se configura la petición: tiempo máximo, cabeceras...
 *  - json_decode($json, true) convierte el texto JSON en un array asociativo de PHP.
 */
declare(strict_types=1);

const URL_OPEN_METEO = 'https://api.open-meteo.com/v1/forecast';

/** Ciudades que ofrece la página: clave => [nombre, latitud, longitud]. */
const CIUDADES = [
    'santiago' => ['Santiago de Compostela', 42.88, -8.54],
    'coruna' => ['A Coruña', 43.37, -8.40],
    'lugo' => ['Lugo', 43.01, -7.56],
    'ourense' => ['Ourense', 42.34, -7.86],
    'pontevedra' => ['Pontevedra', 42.43, -8.65],
    'vigo' => ['Vigo', 42.24, -8.72],
];

/** URL de la petición: tiempo actual y previsión de 3 días en un punto. */
function urlOpenMeteo(float $latitud, float $longitud): string
{
    return URL_OPEN_METEO . '?' . http_build_query([
        'latitude' => $latitud,
        'longitude' => $longitud,
        'current' => 'temperature_2m,relative_humidity_2m,wind_speed_10m,weather_code',
        'daily' => 'weather_code,temperature_2m_max,temperature_2m_min',
        'timezone' => 'Europe/Madrid',
        'forecast_days' => 3,
    ]);
}

/**
 * Pide el tiempo a Open-Meteo y devuelve la respuesta como array asociativo.
 * @throws RuntimeException si no hay conexión o la respuesta no es la esperada
 */
function pedirTiempo(float $latitud, float $longitud): array
{
    $contexto = stream_context_create([
        'http' => [
            'method' => 'GET',
            'header' => "Accept: application/json\r\n",
            'user_agent' => 'MP0613-ejemplos/1.0',      // algunas APIs rechazan peticiones sin User-Agent
            'timeout' => 5,                            // segundos; sin esto, sin red la página esperaría 60 s
            'ignore_errors' => true,                   // leer también el cuerpo de las respuestas 4xx / 5xx
        ],
    ]);
    // Sin red, file_get_contents() devuelve false y PHP escribe un Warning: lo silenciamos con @ porque
    // comprobamos el resultado nosotros y mostramos un mensaje claro.
    $json = @file_get_contents(urlOpenMeteo($latitud, $longitud), false, $contexto);
    if ($json === false) {
        throw new RuntimeException('No se ha podido conectar con Open-Meteo (¿hay conexión a Internet?).');
    }
    return decodificarTiempo($json);
}

/**
 * Convierte el JSON de Open-Meteo en array y comprueba que trae lo que necesitamos.
 * @throws RuntimeException si no es JSON o es un error de la API ({"error": true, "reason": "..."})
 */
function decodificarTiempo(string $json): array
{
    $datos = json_decode($json, true);
    if (!is_array($datos)) {
        throw new RuntimeException('La respuesta de Open-Meteo no es JSON.');
    }
    if (isset($datos['error'])) {
        throw new RuntimeException('Open-Meteo responde con un error: ' . ($datos['reason'] ?? 'desconocido'));
    }
    if (!isset($datos['current']['temperature_2m'], $datos['daily']['time'])) {
        throw new RuntimeException('La respuesta de Open-Meteo no tiene el formato esperado.');
    }
    return $datos;
}

/** Texto del código de tiempo de la Organización Meteorológica Mundial (WMO) que usa Open-Meteo. */
function describirTiempo(int $codigo): string
{
    return match (true) {
        $codigo === 0 => 'Despejado',
        $codigo === 1 => 'Mayormente despejado',
        $codigo === 2 => 'Parcialmente nuboso',
        $codigo === 3 => 'Cubierto',
        $codigo === 45, $codigo === 48 => 'Niebla',
        $codigo >= 51 && $codigo <= 57 => 'Llovizna',
        $codigo >= 61 && $codigo <= 67 => 'Lluvia',
        $codigo >= 71 && $codigo <= 77 => 'Nieve',
        $codigo >= 80 && $codigo <= 82 => 'Chubascos',
        $codigo === 85, $codigo === 86 => 'Chubascos de nieve',
        $codigo >= 95 => 'Tormenta',
        default => "Código $codigo",
    };
}
