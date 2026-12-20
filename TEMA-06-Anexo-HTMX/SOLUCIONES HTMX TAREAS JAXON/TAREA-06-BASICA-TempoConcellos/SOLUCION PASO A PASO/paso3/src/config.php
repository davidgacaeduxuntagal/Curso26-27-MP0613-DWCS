<?php
/*
 * >>> PASO 3 de 4: la primera API web: pedir la previsión a Open-Meteo desde PHP (URL, file_get_contents, json_decode), dibujar la tabla y avisar si el servicio no responde <<<
 *
 * TAREA-06 BÁSICA: El tiempo de las salidas de senderismo (resuelta con htmx, sin Jaxon)
 *  src/config.php: las constantes de la aplicación: los concellos de las salidas y los datos del servicio del
 *  tiempo (Open-Meteo). No escribe nada.
 */
declare(strict_types=1);

date_default_timezone_set('Europe/Madrid');

// los concellos de las salidas del trimestre (id => nombre, ruta, latitud y longitud) y el de la próxima salida
const CONCELLOS = [
    'cangas' => ['nombre' => 'Cangas', 'ruta' => 'Costa da Vela e Cabo Home', 'lat' => 42.2641, 'lon' => -8.7846],
    'baiona' => ['nombre' => 'Baiona', 'ruta' => 'Camiño Portugués da Costa', 'lat' => 42.1167, 'lon' => -8.85],
    'fisterra' => ['nombre' => 'Fisterra', 'ruta' => 'Camiño dos Faros', 'lat' => 42.9049, 'lon' => -9.2629],
    'santiago' => ['nombre' => 'Santiago de Compostela', 'ruta' => 'Última etapa do Camiño Inglés', 'lat' => 42.8805, 'lon' => -8.5457],
    'allariz' => ['nombre' => 'Allariz', 'ruta' => 'Paseo fluvial do Arnoia', 'lat' => 42.1904, 'lon' => -7.8018],
    'folgoso' => ['nombre' => 'Folgoso do Courel', 'ruta' => 'Devesa da Rogueira', 'lat' => 42.5888, 'lon' => -7.1954],
    'cervantes' => ['nombre' => 'Cervantes', 'ruta' => 'Pallozas de Piornedo (Os Ancares)', 'lat' => 42.8693, 'lon' => -7.0626],
    'ribadeo' => ['nombre' => 'Ribadeo', 'ruta' => 'Praia das Catedrais', 'lat' => 43.537, 'lon' => -7.041],
];

const PROXIMA_SALIDA = 'fisterra';      // sale elegido al abrir la página

// el servicio de Open-Meteo: dirección de la API, cómo nos identificamos (User-Agent) y cuánto esperamos
const URL_PREVISION = 'https://api.open-meteo.com/v1/forecast';
const AGENTE_USUARIO = 'MP0613-DWCS-ejemplo/1.0';
const SEGUNDOS_ESPERA = 5;

// Modo sin red (para las pruebas automáticas o para trabajar sin conexión): con la variable de entorno
// MODO_SIN_RED=1 no se llama al servicio, se leen las respuestas reales guardadas en la carpeta respuestas/.
define('MODO_SIN_RED', getenv('MODO_SIN_RED') === '1');
const CARPETA_RESPUESTAS = __DIR__ . '/../respuestas';

// TODO: la caché: carpeta y segundos que vale una previsión guardada (30 minutos; las pruebas lo acortan)
