<?php
/*
 * TAREA-07 BÁSICA: La carta del Bar Baio por SOAP
 *  - config.php: constantes que usan el servicio (servicio.php) y la página cliente (index.php).
 */
// rutas de los ficheros del servicio: la carta en JSON y el WSDL escrito a mano
const RUTA_CARTA = __DIR__ . '/datos/carta.json';
const RUTA_WSDL = __DIR__ . '/carta.wsdl.xml';

// dirección que figura en la soap:address del WSDL (servicio.php la cambia por la suya al servirlo)
const DIRECCION_EN_WSDL = 'http://127.0.0.1:8000/servicio.php';

// dirección del servicio para el cliente (cámbiala aquí o con la variable de entorno URL_SERVICIO)
// Con el servidor integrado de PHP, el servicio y el cliente van en DOS servidores distintos (php -S atiende
// las peticiones de una en una y la página se quedaría esperando por su propio servicio):
//     php -S 127.0.0.1:8000      (servicio, en esta carpeta)
//     php -S 127.0.0.1:8001      (cliente, en esta carpeta, en otra terminal) -> http://127.0.0.1:8001
// (127.0.0.1 mejor que "localhost": en Windows, "localhost" prueba antes IPv6 y cada llamada tarda unos 2 s)
// En XAMPP (Apache sí atiende varias peticiones a la vez) sería, por ejemplo:
//     http://127.0.0.1/carta-baio/servicio.php
define('URL_SERVICIO', getenv('URL_SERVICIO') ?: 'http://127.0.0.1:8000/servicio.php');
define('URL_WSDL', URL_SERVICIO . '?wsdl');
