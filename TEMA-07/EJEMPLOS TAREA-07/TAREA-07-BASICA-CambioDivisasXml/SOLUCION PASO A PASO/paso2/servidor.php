<?php
/*
 * servidor.php — El servicio web SOAP de cambio de divisas, SIN WSDL.
 *  - POST servidor.php: recibe un sobre SOAP, SoapServer llama al método de ServicioDivisas que se pide
 *    y responde con otro sobre (o con un Fault, con el código HTTP 500).
 *  - GET servidor.php (abrirlo en el navegador): una página que explica las operaciones. Sin WSDL, el
 *    programador del cliente tiene que saber de antemano qué operaciones hay y qué parámetros llevan.
 */
// TODO: tipos estrictos y ficheros: constantes, funciones, la tabla de cambios y la clase del servicio

// TODO: si no es un POST (lo han abierto en el navegador): página que explica el servicio, y terminar

// TODO: crear el SoapServer sin WSDL (opción uri), publicar la clase ServicioDivisas y atender la petición
