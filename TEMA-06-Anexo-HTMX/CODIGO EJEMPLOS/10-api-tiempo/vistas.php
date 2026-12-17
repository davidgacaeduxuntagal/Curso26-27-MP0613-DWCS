<?php
/*
 * 10-api-tiempo/vistas.php
 * e(), esPeticionHtmx() y la vista del tiempo de una ciudad (la usan index.php y tiempo-ciudad.php).
 * Los datos de la API son datos EXTERNOS: también se escapan antes de meterlos en el HTML.
 */
declare(strict_types=1);

function e(string|int|float $texto): string
{
    return htmlspecialchars((string) $texto, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function esPeticionHtmx(): bool
{
    return ($_SERVER['HTTP_HX_REQUEST'] ?? '') === 'true'
        && ($_SERVER['HTTP_HX_HISTORY_RESTORE_REQUEST'] ?? '') !== 'true';
}

/** Ciudad de la petición (?ciudad=...) si está en la lista blanca; null si falta o no es válida. */
function ciudadPedida(): ?string
{
    $ciudad = $_GET['ciudad'] ?? null;
    return is_string($ciudad) && isset(CIUDADES[$ciudad]) ? $ciudad : null;
}

/** HTML con el tiempo de una ciudad (o un mensaje de error si no se puede obtener). */
function vistaTiempo(string $ciudad): string
{
    $nombre = CIUDADES[$ciudad][0];
    try {
        $tiempo = obtenerTiempo($ciudad);
    } catch (RuntimeException $ex) {
        return '<p class="mensaje-error">' . e($ex->getMessage()) . '</p>';
    }
    $actual = $tiempo['datos']['current'];
    $diario = $tiempo['datos']['daily'];

    $origen = match ($tiempo['origen']) {
        'api' => 'Datos recibidos ahora de Open-Meteo.',
        'cache' => "Datos de la caché (pedidos a Open-Meteo hace {$tiempo['minutos']} min).",
        'grabada' => 'MODO_SIN_RED: respuesta real grabada el ' . date('d/m/Y H:i', strtotime($actual['time'])) . '.',
        'caducada' => '',
    };
    $html = '';
    if ($tiempo['origen'] === 'caducada') {
        $html .= '<p class="aviso">' . e($tiempo['aviso']) . " Se muestran los últimos datos guardados (de hace {$tiempo['minutos']} min).</p>";
    }
    $html .= '<h2>' . e($nombre) . ': ' . e(describirTiempo((int) $actual['weather_code'])) . '</h2>'
        . '<p>' . e($actual['temperature_2m']) . ' °C, humedad ' . e($actual['relative_humidity_2m']) . ' %, viento '
        . e($actual['wind_speed_10m']) . ' km/h <small>(' . e(date('d/m H:i', strtotime($actual['time']))) . ')</small></p><ul>';
    foreach ($diario['time'] as $i => $dia) {
        $html .= '<li>' . e(date('d/m', strtotime($dia))) . ': ' . e(describirTiempo((int) $diario['weather_code'][$i]))
            . ', ' . e($diario['temperature_2m_min'][$i]) . ' / ' . e($diario['temperature_2m_max'][$i]) . ' °C</li>';
    }
    return $html . '</ul><p class="nota">' . e($origen) . '</p>';
}
