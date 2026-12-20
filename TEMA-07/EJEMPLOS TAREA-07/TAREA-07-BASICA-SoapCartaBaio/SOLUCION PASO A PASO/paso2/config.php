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

// TODO: dirección del servicio para el cliente (cámbiala aquí o con la variable de entorno URL_SERVICIO)
