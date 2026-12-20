<?php
/*
 * 01-open-meteo/2-curl.php
 *  La misma llamada a Open-Meteo con cURL, la extensión que usan los clientes de APIs en PHP: deja elegir el
 *  método y las cabeceras, leer el código de estado y cada cabecera de la respuesta, pedir el cuerpo
 *  comprimido, poner tiempos máximos y distinguir un fallo de RED (no hay respuesta) de un ERROR HTTP (hay
 *  respuesta, con un código 4xx o 5xx).
 *
 *  Ejecutar:  php 2-curl.php        (o en el navegador)
 *  Necesita Internet. Sin red avisa y enseña la respuesta guardada en datos/respuesta-open-meteo.json.
 *  HTTPS: cURL comprueba el certificado del servidor con la lista de autoridades de curl.cainfo (php.ini;
 *  el XAMPP la trae configurada). Si en tu equipo falla con "SSL certificate problem", descarga cacert.pem
 *  de https://curl.se/docs/caextract.html y pon su ruta en curl.cainfo y openssl.cafile. NUNCA desactives
 *  la comprobación (CURLOPT_SSL_VERIFYPEER = false): cualquiera podría hacerse pasar por la API.
 */
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    header('Content-Type: text/plain; charset=utf-8');
}

/**
 * Hace un GET a la API y devuelve [código de estado, cabeceras (nombre en minúsculas => valor), cuerpo].
 * Lanza RuntimeException si no hay respuesta (sin red, DNS, tiempo agotado...).
 */
function pedirGet(string $url): array
{
    $cabeceras = [];
    $curl = curl_init($url);
    curl_setopt_array($curl, [
        CURLOPT_RETURNTRANSFER => true,                         // devolver el cuerpo, no imprimirlo
        CURLOPT_HTTPHEADER => ['Accept: application/json', 'User-Agent: MP0613-ejemplos/1.0'],
        CURLOPT_ENCODING => '',                                 // Accept-Encoding con lo que sepa descomprimir (gzip...)
        CURLOPT_CONNECTTIMEOUT => 10,                            // segundos para conectar
        CURLOPT_TIMEOUT => 10,                                  // segundos para toda la petición
        CURLOPT_HEADERFUNCTION => function ($curl, string $linea) use (&$cabeceras): int {
            if (str_contains($linea, ':')) {                    // "Nombre: valor" (la primera línea es "HTTP/1.1 200 OK")
                [$nombre, $valor] = explode(':', $linea, 2);
                $cabeceras[strtolower(trim($nombre))] = trim($valor);
            }
            return strlen($linea);                              // obligatorio: los bytes leídos
        },
    ]);
    $cuerpo = curl_exec($curl);
    if ($cuerpo === false) {                                    // fallo de RED: no hay respuesta HTTP
        throw new RuntimeException(curl_error($curl), curl_errno($curl));
    }
    $estado = curl_getinfo($curl, CURLINFO_RESPONSE_CODE);     // un 404 o un 500 NO son un fallo para cURL
    return [$estado, $cabeceras, $cuerpo];                      // (desde PHP 8.0 no hace falta curl_close)
}

$base = 'https://api.open-meteo.com/v1/forecast';
$vigo = ['latitude' => 42.2406, 'longitude' => -8.7207, 'timezone' => 'Europe/Madrid'];

// 1) El tiempo de ahora y la previsión de 3 días ---------------------------------------------------------
$url = $base . '?' . http_build_query($vigo + [
    'current' => 'temperature_2m,wind_speed_10m,weather_code',
    'daily' => 'temperature_2m_max,temperature_2m_min,precipitation_probability_max',
    'forecast_days' => 3,
]);
try {
    [$estado, $cabeceras, $cuerpo] = pedirGet($url);
} catch (RuntimeException $e) {
    echo "No se puede conectar con Open-Meteo (error de cURL {$e->getCode()}: {$e->getMessage()}).\n";
    echo "Así es una respuesta real, guardada en datos/respuesta-open-meteo.json:\n\n";
    echo file_get_contents(__DIR__ . '/datos/respuesta-open-meteo.json');
    exit(1);
}
echo "GET $url\n";
echo "-> $estado, {$cabeceras['content-type']}, comprimida: " . ($cabeceras['content-encoding'] ?? 'no') . "\n";
echo "-> límite: quedan {$cabeceras['x-ratelimit-remaining']} de {$cabeceras['x-ratelimit-limit']} peticiones por minuto\n\n";

$datos = json_decode($cuerpo, true, 512, JSON_THROW_ON_ERROR);
$codigosWmo = [0 => 'despejado', 1 => 'casi despejado', 2 => 'nubes y claros', 3 => 'cubierto', 45 => 'niebla',
               51 => 'llovizna', 61 => 'lluvia débil', 63 => 'lluvia', 65 => 'lluvia fuerte', 80 => 'chubascos'];
$ahora = $datos['current'];
printf("Ahora en Vigo: %.1f °C, viento %.1f km/h, %s\n", $ahora['temperature_2m'], $ahora['wind_speed_10m'],
       $codigosWmo[$ahora['weather_code']] ?? "código WMO {$ahora['weather_code']}");
foreach ($datos['daily']['time'] as $i => $dia) {               // "daily" trae una lista por variable
    printf("  %s: %4.1f / %4.1f °C, lluvia %3d %%\n", $dia, $datos['daily']['temperature_2m_min'][$i],
           $datos['daily']['temperature_2m_max'][$i], $datos['daily']['precipitation_probability_max'][$i]);
}

// 2) Los errores HTTP: hay respuesta, pero con un código 4xx -------------------------------------------------
echo "\n";
try {
    [$estado, $cabeceras, $cuerpo] = pedirGet($base . '?' . http_build_query(['latitude' => 200, 'longitude' => -8.72, 'current' => 'temperature_2m']));
    $problema = json_decode($cuerpo, true);
    echo "latitude=200 -> $estado: {$problema['reason']}\n";  // 400: Latitude must be in range of -90 to 90°...
    [$estado] = pedirGet('https://api.open-meteo.com/v1/no-existe');
    echo "/v1/no-existe -> $estado\n";                          // 404: el recurso no existe
} catch (RuntimeException $e) {
    echo "Sin respuesta de Open-Meteo: {$e->getMessage()}\n";
}

// 3) Un fallo de red: un servidor que no existe ------------------------------------------------------------
try {
    pedirGet('https://api.open-meteo.invalid/v1/forecast');
} catch (RuntimeException $e) {
    echo "Servidor inexistente -> sin respuesta (error de cURL {$e->getCode()})\n";   // 6: no se pudo resolver el nombre
}
