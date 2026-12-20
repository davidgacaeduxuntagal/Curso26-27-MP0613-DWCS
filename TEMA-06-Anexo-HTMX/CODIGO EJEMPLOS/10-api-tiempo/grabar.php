<?php
/*
 * 10-api-tiempo/grabar.php
 * Script de consola (no es una página web): pide a Open-Meteo el tiempo de las seis ciudades y guarda las
 * respuestas en grabadas/<ciudad>.json, que se usan con MODO_SIN_RED=1 (clases sin Internet).
 *
 *     php grabar.php            (en la carpeta 10-api-tiempo, con conexión a Internet)
 */
declare(strict_types=1);

require __DIR__ . '/tiempo.php';

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('Este script se ejecuta desde la consola: php grabar.php');
}

foreach (CIUDADES as $clave => [$nombre, $latitud, $longitud]) {
    try {
        $json = descargarTiempo($latitud, $longitud);
        $datos = decodificarTiempo($json);
        // Se guarda formateada (JSON_PRETTY_PRINT) para poder leerla
        file_put_contents(__DIR__ . "/grabadas/$clave.json",
            json_encode($datos, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRESERVE_ZERO_FRACTION | JSON_THROW_ON_ERROR) . "\n");
        echo "$nombre: grabada ({$datos['current']['time']}, {$datos['current']['temperature_2m']} °C)\n";
    } catch (RuntimeException $ex) {
        echo "$nombre: ERROR: {$ex->getMessage()}\n";
    }
}
