<?php
/*
 * 11-jaxon-api-tiempo/public/index.php
 * Jaxon + una API web: al pulsar "Consultar", el navegador llama por AJAX (Jaxon) a la función PHP verTiempo();
 * esta pide el tiempo a Open-Meteo DESDE EL SERVIDOR (file_get_contents, ver ../tiempo.php) y responde con el
 * HTML del resultado (orden assign en la respuesta de Jaxon). El navegador solo habla con nuestro servidor.
 *
 *  - Ventaja de llamar a la API desde PHP: si la API necesitase una clave, quedaría en el servidor (en
 *    JavaScript cualquiera podría verla), y se pueden guardar o combinar los datos con la base de datos.
 *  - Los datos de la API son datos externos: se escapan con htmlspecialchars() antes de meterlos en innerHTML.
 *  - Sin red, verTiempo() captura la excepción y muestra un mensaje en lugar de un error de PHP.
 *
 * Cómo probarlo: en la carpeta CODIGO EJEMPLOS, php -S localhost:8000
 * y abre http://localhost:8000/11-jaxon-api-tiempo/public/
 */
declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../tiempo.php';

use Jaxon\Jaxon;
use function Jaxon\jaxon;

/** Escapa un texto para escribirlo en HTML. */
function e(string|int|float $texto): string
{
    return htmlspecialchars((string) $texto, ENT_QUOTES, 'UTF-8');
}

/** Pide el tiempo de una ciudad a Open-Meteo y lo coloca en el <div id="tiempo">. */
function verTiempo(mixed $ciudad): void
{
    $respuesta = jaxon()->getResponse();
    if (!is_string($ciudad) || !isset(CIUDADES[$ciudad])) {          // solo las ciudades de la lista
        $respuesta->assign('tiempo', 'innerHTML', 'Ciudad desconocida.');
        return;
    }
    [$nombre, $latitud, $longitud] = CIUDADES[$ciudad];
    try {
        $datos = pedirTiempo($latitud, $longitud);
    } catch (RuntimeException $ex) {
        $respuesta->assign('tiempo', 'innerHTML', '<p class="error">' . e($ex->getMessage()) . '</p>');
        return;
    }

    $actual = $datos['current'];
    $html = '<h2>' . e($nombre) . ': ' . e(describirTiempo((int) $actual['weather_code'])) . '</h2>'
        . '<p>' . e($actual['temperature_2m']) . ' °C, viento ' . e($actual['wind_speed_10m']) . ' km/h'
        . ' (' . e($actual['time']) . ')</p><ul>';
    foreach ($datos['daily']['time'] as $i => $dia) {
        $html .= '<li>' . e(date('d/m', strtotime($dia))) . ': '
            . e(describirTiempo((int) $datos['daily']['weather_code'][$i])) . ', '
            . e($datos['daily']['temperature_2m_min'][$i]) . ' / ' . e($datos['daily']['temperature_2m_max'][$i]) . ' °C</li>';
    }
    $respuesta->assign('tiempo', 'innerHTML', $html . '</ul>');
}

$jaxon = jaxon();
$jaxon->register(Jaxon::CALLABLE_FUNCTION, 'verTiempo');
try {
    if ($jaxon->canProcessRequest()) {
        $jaxon->processRequest();
    }
} catch (Throwable $ex) {               // función o método que no existe, parámetro de otro tipo...
    error_log('Jaxon: ' . $ex->getMessage());   // el detalle va al log; al navegador, nada de rutas ni código
    http_response_code(400);
    exit('Petición no válida.');
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>El tiempo con Jaxon y Open-Meteo</title>
    <style>.error { color: #b00; }</style>
</head>
<body>
<h1>El tiempo en Galicia (Jaxon + Open-Meteo)</h1>
<select id="ciudad">
    <?php foreach (CIUDADES as $clave => [$nombre]): ?>
        <option value="<?= e($clave) ?>"><?= e($nombre) ?></option>
    <?php endforeach; ?>
</select>
<button type="button" onclick="consultar()">Consultar</button>
<div id="tiempo"></div>
<p><small>Datos: <a href="https://open-meteo.com/">Open-Meteo.com</a> (CC BY 4.0)</small></p>

<script>
    function consultar() {
        document.getElementById('tiempo').textContent = 'Consultando...';
        jaxon_verTiempo(document.getElementById('ciudad').value);
    }
</script>
<?php
echo $jaxon->getJs();
echo $jaxon->getScript();
?>
</body>
</html>
