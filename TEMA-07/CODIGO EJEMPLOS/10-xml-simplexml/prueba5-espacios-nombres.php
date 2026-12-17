<?php
/*
 * prueba5-espacios-nombres.php — Leer un mensaje SOAP con SimpleXML: elementos con espacio de nombres (prefijos).
 *
 * Ejecútalo en la terminal (php prueba5-espacios-nombres.php) o en el navegador.
 * Lee datos/respuesta-getPVP.xml, una respuesta SOAP real del servicio de la tienda (carpeta 20).
 * Los elementos con prefijo (SOAP-ENV:Body, ns1:getPvpResponse) NO se ven con ->Body: hay que pedirlos con
 * children(URI del espacio de nombres) o con XPath registrando un prefijo. Normalmente no hace falta, porque
 * SoapClient lo hace por nosotros, pero sí para leer el campo "any" de algunos servicios (carpeta 12).
 * Salida esperada:
 *   ->Body sin espacio de nombres: 0 elementos
 *   PVP (children): 270
 *   PVP (xpath): 270
 *   Atributo con ['xsi:type']: ""
 *   Atributo con attributes(NS_XSI)['type']: "xsd:float"
 *   Atributo sin prefijo con ['id']: ""
 *   Atributo sin prefijo con attributes()['id']: "7"
 */
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    header('Content-Type: text/plain; charset=UTF-8');
}

const NS_SOAP = 'http://schemas.xmlsoap.org/soap/envelope/';
const NS_TIENDA = 'urn:tienda';

$sobre = simplexml_load_file(__DIR__ . '/datos/respuesta-getPVP.xml');
if ($sobre === false) {
    exit('No se puede leer la respuesta de ejemplo.' . PHP_EOL);
}

echo '->Body sin espacio de nombres: ', count($sobre->Body), ' elementos', PHP_EOL;

// 1.- children(URI): baja a los hijos de ESE espacio de nombres. <return> no tiene prefijo: children() sin URI
$respuesta = $sobre->children(NS_SOAP)->Body->children(NS_TIENDA)->getPvpResponse;
echo 'PVP (children): ', (float) $respuesta->children()->return, PHP_EOL;

// 2.- XPath: el prefijo de la consulta es nuestro (no tiene por qué coincidir con el del documento)
$sobre->registerXPathNamespace('s', NS_SOAP);
$sobre->registerXPathNamespace('t', NS_TIENDA);
$resultado = $sobre->xpath('/s:Envelope/s:Body/t:getPvpResponse/return');
echo 'PVP (xpath): ', (float) $resultado[0], PHP_EOL;

// 3.- Atributos y espacios de nombres. Al leer un atributo de un elemento obtenido con children(URI):
//     - si el atributo tiene prefijo (xsi:type), se pide con attributes(URI de ese espacio de nombres);
//     - si NO lo tiene, $nodo['atributo'] devuelve "" y hay que usar $nodo->attributes()['atributo'].
const NS_XSI = 'http://www.w3.org/2001/XMLSchema-instance';
$return = $respuesta->children()->return;
echo "Atributo con ['xsi:type']: \"", $return['xsi:type'], '"', PHP_EOL;
echo "Atributo con attributes(NS_XSI)['type']: \"", $return->attributes(NS_XSI)['type'], '"', PHP_EOL;

$sobre2 = simplexml_load_string('<s:raiz xmlns:s="urn:ejemplo"><s:item id="7">Nintendo</s:item></s:raiz>');
$item = $sobre2->children('urn:ejemplo')->item;
echo "Atributo sin prefijo con ['id']: \"", $item['id'], '"', PHP_EOL;                       // ""
echo "Atributo sin prefijo con attributes()['id']: \"", $item->attributes()['id'], '"', PHP_EOL;  // "7"
