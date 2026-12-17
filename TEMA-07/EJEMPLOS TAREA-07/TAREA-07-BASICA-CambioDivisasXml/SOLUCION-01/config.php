<?php
/*
 * config.php — Constantes de la aplicación (no escribe nada).
 */
// zona horaria: la caché "de hoy" depende de la fecha
date_default_timezone_set('Europe/Madrid');

// datos del BCE: dirección del XML del día, copia guardada, caché y espacios de nombres del XML
const URL_BCE = 'https://www.ecb.europa.eu/stats/eurofxref/eurofxref-daily.xml';
const COPIA_BCE = __DIR__ . '/datos/eurofxref-daily.xml';           // copia guardada (se usa si no hay red)
const CACHE_BCE = __DIR__ . '/datos/cache/eurofxref-hoy.xml';       // la última descarga (vale el mismo día)
const AGENTE_USUARIO = 'MP0613-DWCS-ejemplo/1.0';                  // User-Agent con el que nos identificamos
const NS_GESMES = 'http://www.gesmes.org/xml/2002-08-01';           // prefijo gesmes: en el XML
const NS_BCE = 'http://www.ecb.int/vocabulary/2002-08-01/eurofxref'; // espacio de nombres POR DEFECTO del XML
// Con la variable de entorno MODO_SIN_RED=1 no se descarga nada: siempre la copia guardada (así son las pruebas)
define('MODO_SIN_RED', getenv('MODO_SIN_RED') === '1');

// nombres de las monedas para la página (el XML solo trae el código ISO 4217)
const NOMBRES_MONEDAS = [
    'AUD' => 'Dólar australiano',
    'BRL' => 'Real brasileño',
    'CAD' => 'Dólar canadiense',
    'CHF' => 'Franco suizo',
    'CNY' => 'Yuan chino',
    'CZK' => 'Corona checa',
    'DKK' => 'Corona danesa',
    'EUR' => 'Euro',
    'GBP' => 'Libra esterlina',
    'HKD' => 'Dólar de Hong Kong',
    'HUF' => 'Forinto húngaro',
    'IDR' => 'Rupia indonesia',
    'ILS' => 'Nuevo séquel israelí',
    'INR' => 'Rupia india',
    'ISK' => 'Corona islandesa',
    'JPY' => 'Yen japonés',
    'KRW' => 'Won surcoreano',
    'MXN' => 'Peso mexicano',
    'MYR' => 'Ringit malayo',
    'NOK' => 'Corona noruega',
    'NZD' => 'Dólar neozelandés',
    'PHP' => 'Peso filipino',
    'PLN' => 'Esloti polaco',
    'RON' => 'Leu rumano',
    'SEK' => 'Corona sueca',
    'SGD' => 'Dólar de Singapur',
    'THB' => 'Bat tailandés',
    'TRY' => 'Lira turca',
    'USD' => 'Dólar estadounidense',
    'ZAR' => 'Rand sudafricano',
];

// datos del servicio SOAP: su uri (el espacio de nombres de los mensajes) y el importe máximo
const URI_SERVICIO = 'urn:ies-rodeira:divisas';
const IMPORTE_MAXIMO = 1000000;
