<?php
/*
 * 06-api-web-open-meteo/tiempo-php.php
 * Una primera mirada a una API web, desde PHP: el SERVIDOR pide el tiempo a Open-Meteo (con las funciones de
 * tiempo.php) y genera la página con el resultado. El navegador nunca habla con Open-Meteo.
 *
 *  - ?ciudad=vigo elige la ciudad (solo se aceptan las claves de CIUDADES).
 *  - ?guardada=1 muestra la respuesta real guardada en ../datos/open-meteo-santiago.json: sirve para ver el
 *    formato sin conexión a Internet.
 *  - Sin red, la página no da un error de PHP: muestra un mensaje y el enlace a la respuesta guardada.
 *
 * Cómo probarlo: en la carpeta CODIGO EJEMPLOS, php -S localhost:8000
 * y abre http://localhost:8000/06-api-web-open-meteo/tiempo-php.php
 */
declare(strict_types=1);

require __DIR__ . '/tiempo.php';

const RESPUESTA_GUARDADA = __DIR__ . '/../datos/open-meteo-santiago.json';

$clave = is_string($_GET['ciudad'] ?? null) && isset(CIUDADES[$_GET['ciudad']]) ? $_GET['ciudad'] : 'santiago';
$guardada = isset($_GET['guardada']);
[$nombreCiudad, $latitud, $longitud] = CIUDADES[$guardada ? 'santiago' : $clave];

$tiempo = null;
$error = '';
try {
    $tiempo = $guardada
        ? decodificarTiempo((string) file_get_contents(RESPUESTA_GUARDADA))
        : pedirTiempo($latitud, $longitud);
} catch (RuntimeException $ex) {
    $error = $ex->getMessage();
}

/** Escapa un texto para escribirlo en HTML (contenido o atributo). */
function e(string|int|float $texto): string
{
    return htmlspecialchars((string) $texto, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <title>El tiempo (API web desde PHP)</title>
</head>
<body class="bg-light">
<div class="container mt-4" style="max-width: 40rem;">
    <h1 class="h3">El tiempo en Galicia <small class="text-muted">(PHP + Open-Meteo)</small></h1>

    <form method="get" class="d-flex gap-2 mb-3">
        <select name="ciudad" class="form-select">
            <?php foreach (CIUDADES as $c => [$nombre]): ?>
                <option value="<?= e($c) ?>" <?= $c === $clave ? 'selected' : '' ?>><?= e($nombre) ?></option>
            <?php endforeach; ?>
        </select>
        <button class="btn btn-primary">Consultar</button>
    </form>

    <?php if ($error !== ''): ?>
        <div class="alert alert-warning">
            <?= e($error) ?> <a href="?guardada=1">Ver la respuesta guardada</a>.
        </div>
    <?php else: ?>
        <?php if ($guardada): ?>
            <div class="alert alert-info">Respuesta guardada (<?= e($tiempo['current']['time']) ?>), no datos actuales.</div>
        <?php endif; ?>
        <?php $actual = $tiempo['current']; $unidades = $tiempo['current_units']; ?>
        <div class="card mb-3">
            <div class="card-body">
                <h2 class="h5"><?= e($nombreCiudad) ?>: <?= e(describirTiempo((int) $actual['weather_code'])) ?></h2>
                <p class="mb-0">
                    <?= e($actual['temperature_2m']) ?> <?= e($unidades['temperature_2m']) ?> ·
                    humedad <?= e($actual['relative_humidity_2m']) ?> <?= e($unidades['relative_humidity_2m']) ?> ·
                    viento <?= e($actual['wind_speed_10m']) ?> <?= e($unidades['wind_speed_10m']) ?>
                </p>
            </div>
        </div>
        <table class="table table-sm">
            <thead><tr><th>Día</th><th>Previsión</th><th class="text-end">Mín.</th><th class="text-end">Máx.</th></tr></thead>
            <tbody>
            <?php foreach ($tiempo['daily']['time'] as $i => $dia): ?>
                <tr>
                    <td><?= e(date('d/m/Y', strtotime($dia))) ?></td>
                    <td><?= e(describirTiempo((int) $tiempo['daily']['weather_code'][$i])) ?></td>
                    <td class="text-end"><?= e($tiempo['daily']['temperature_2m_min'][$i]) ?> °C</td>
                    <td class="text-end"><?= e($tiempo['daily']['temperature_2m_max'][$i]) ?> °C</td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
    <p class="small text-muted">Datos: <a href="https://open-meteo.com/">Open-Meteo.com</a> (CC BY 4.0)</p>
</div>
</body>
</html>
