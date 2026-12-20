<?php
/*
 * >>> PASO 1 de 4: descomposición del problema (solo TODOs, sin código PHP; el WSDL, solo con sus partes) <<<
 *
 * TAREA-07 BÁSICA: La carta del Bar Baio por SOAP
 *  - servicio.php: el servicio web SOAP de la carta.
 *      GET  servicio.php?wsdl  devuelve el WSDL, con la soap:address apuntando a ESTE script.
 *      POST servicio.php       recibe un sobre SOAP, llama al método de CartaBaio y responde con otro sobre.
 *  - Pruébalo:  curl http://127.0.0.1:8000/servicio.php?wsdl
 */
// TODO: tipos estrictos y ficheros comunes: constantes, funciones, la clase Plato y la clase del servicio

// TODO: GET servicio.php?wsdl: devolver el WSDL cambiando la dirección de soap:address por la URL de este script

// TODO: cualquier otra petición que no sea POST (abrirlo en el navegador): explicar qué es esto

// TODO: POST: el SoapServer lee el sobre de la petición, llama al método de CartaBaio y escribe la respuesta
