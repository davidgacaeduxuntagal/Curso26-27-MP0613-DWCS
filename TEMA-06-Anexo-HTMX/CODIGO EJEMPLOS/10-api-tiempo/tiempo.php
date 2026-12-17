<?php
/*
 * 10-api-tiempo/tiempo.php
 * Funciones para pedir el tiempo a la API web de Open-Meteo DESDE PHP, con caché en un fichero (30 minutos) y un
 * "modo sin red" para clase. Son las de 11-jaxon-api-tiempo/tiempo.php de los apuntes de Jaxon, ampliadas.
 *
 *  - file_get_contents() admite una URL https:// (necesita allow_url_fopen = On y la extensión openssl, activas
 *    en XAMPP). stream_context_create() configura la petición: método, cabeceras, User-Agent y tiempo máximo.
 *  - http_build_query() construye la parte ?latitude=...&longitude=... codificando cada valor.
 *  - json_decode(..., flags: JSON_THROW_ON_ERROR) lanza JsonException si la respuesta no es JSON (sin esa
 *    opción devolvería null y habría que comprobarlo a mano).
 *  - Caché: Open-Meteo actualiza sus datos cada 15 minutos; guardar la respuesta 30 minutos evita repetir la
 *    misma petición cada vez que alguien cambia de ciudad (y si la API falla, se puede enseñar la última).
 *  - MODO_SIN_RED=1 (variable de entorno): no se conecta a Internet; usa las respuestas reales grabadas en
 *    grabadas/<ciudad>.json (se graban con: php grabar.php).
 *
 * Datos: Open-Meteo.com (CC BY 4.0). Sin clave ni registro para uso no comercial.
 */
declare(strict_types=1);

date_default_timezone_set('Europe/Madrid');     // las horas de Open-Meteo vienen en hora de Madrid (timezone)

const URL_OPEN_METEO = 'https://api.open-meteo.com/v1/forecast';
const USER_AGENT = 'MP0613-DWCS-ejemplo/1.0';     // identifica el programa (algunas APIs rechazan las peticiones sin él)
const DURACION_CACHE = 30 * 60;                   // segundos

/** Ciudades que ofrece la página: clave => [nombre, latitud, longitud]. Lista blanca: no se acepta otra. */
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
 * Hace la petición HTTP a Open-Meteo y devuelve el JSON (texto).
 * @throws RuntimeException si no hay conexión
 */
function descargarTiempo(float $latitud, float $longitud): string
{
    $contexto = stream_context_create([
        'http' => [
            'method' => 'GET',
            'header' => "Accept: application/json\r\n",
            'user_agent' => USER_AGENT,
            'timeout' => 5,                 // segundos; sin esto, sin red la página esperaría 60 s
            'ignore_errors' => true,        // leer también el cuerpo de las respuestas 4xx / 5xx (traen el motivo)
        ],
    ]);
    // Sin red, file_get_contents() devuelve false y escribe un Warning: se silencia con @ porque se comprueba el
    // resultado y se lanza una excepción con un mensaje claro.
    $json = @file_get_contents(urlOpenMeteo($latitud, $longitud), false, $contexto);
    if ($json === false) {
        throw new RuntimeException('No se ha podido conectar con Open-Meteo (¿hay conexión a Internet?).');
    }
    return $json;
}

/**
 * Convierte el JSON de Open-Meteo en array y comprueba que trae lo que se necesita.
 * @throws RuntimeException si no es JSON o es un error de la API ({"error": true, "reason": "..."})
 */
function decodificarTiempo(string $json): array
{
    try {
        $datos = json_decode($json, associative: true, flags: JSON_THROW_ON_ERROR);
    } catch (JsonException) {
        throw new RuntimeException('La respuesta de Open-Meteo no es JSON.');
    }
    if (!is_array($datos)) {
        throw new RuntimeException('La respuesta de Open-Meteo no es un objeto JSON.');
    }
    if (isset($datos['error'])) {
        throw new RuntimeException('Open-Meteo responde con un error: ' . ($datos['reason'] ?? 'desconocido'));
    }
    if (!isset($datos['current']['temperature_2m'], $datos['daily']['time'])) {
        throw new RuntimeException('La respuesta de Open-Meteo no tiene el formato esperado.');
    }
    return $datos;
}

/** Carpeta de la caché (variable de entorno DATOS_EJEMPLOS o cache/ en este ejemplo); se crea si no existe. */
function carpetaCache(): string
{
    $carpeta = (getenv('DATOS_EJEMPLOS') ?: __DIR__) . '/cache';
    if (!is_dir($carpeta)) {
        mkdir($carpeta, 0775, true);
    }
    return $carpeta;
}

/**
 * El tiempo de una ciudad de CIUDADES. Devuelve los datos y de dónde salen:
 *   origen 'api'      recién pedidos a Open-Meteo        'cache'    de la caché (menos de 30 min)
 *          'grabada'  respuesta grabada (MODO_SIN_RED=1)  'caducada' Open-Meteo no responde: la última guardada
 * @return array{datos: array, origen: string, minutos: int, aviso: string}
 * @throws RuntimeException si no hay datos de ninguna forma
 */
function obtenerTiempo(string $ciudad): array
{
    [, $latitud, $longitud] = CIUDADES[$ciudad];

    if (getenv('MODO_SIN_RED') === '1') {
        $json = file_get_contents(__DIR__ . "/grabadas/$ciudad.json");
        return ['datos' => decodificarTiempo($json), 'origen' => 'grabada', 'minutos' => 0, 'aviso' => ''];
    }

    $fichero = carpetaCache() . "/tiempo-$ciudad.json";
    $edad = is_file($fichero) ? time() - (int) filemtime($fichero) : null;
    if ($edad !== null && $edad < DURACION_CACHE) {
        return ['datos' => decodificarTiempo(file_get_contents($fichero)), 'origen' => 'cache',
            'minutos' => intdiv($edad, 60), 'aviso' => ''];
    }

    try {
        $json = descargarTiempo($latitud, $longitud);
        $datos = decodificarTiempo($json);                       // si no es válida, no se guarda
        file_put_contents($fichero, $json, LOCK_EX);
        return ['datos' => $datos, 'origen' => 'api', 'minutos' => 0, 'aviso' => ''];
    } catch (RuntimeException $ex) {
        if ($edad === null) {
            throw $ex;                                          // ni red ni caché: no hay nada que enseñar
        }
        error_log('Open-Meteo: ' . $ex->getMessage());
        return ['datos' => decodificarTiempo(file_get_contents($fichero)), 'origen' => 'caducada',
            'minutos' => intdiv($edad, 60), 'aviso' => $ex->getMessage()];
    }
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
