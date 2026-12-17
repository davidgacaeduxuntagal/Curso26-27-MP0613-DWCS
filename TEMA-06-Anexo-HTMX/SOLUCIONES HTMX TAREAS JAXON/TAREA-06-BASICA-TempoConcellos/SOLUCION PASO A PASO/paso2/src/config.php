<?php
/*
 * >>> PASO 2 de 4: los concellos en config.php, la página con el desplegable y htmx: hx-get a prever.php al cargar y al cambiar, aviso «Consultando...» con hx-indicator, validación del id y aviso fuera de banda (hx-swap-oob); la previsión es todavía un texto provisional <<<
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

// TODO: el servicio de Open-Meteo: dirección de la API, cómo nos identificamos (User-Agent) y cuánto esperamos

// TODO: la caché: carpeta y segundos que vale una previsión guardada (30 minutos; las pruebas lo acortan)
