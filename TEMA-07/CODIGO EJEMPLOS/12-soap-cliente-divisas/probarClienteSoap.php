<?php
/*
 * probarClienteSoap.php — Un servicio que devuelve XML "dentro" de la respuesta: el campo any.
 *
 * Servicio de tipos de cambio del Banco Central de Armenia (programado en .NET):
 *   https://api.cba.am/exchangerates.asmx?WSDL
 * La operación ISOCodesDetailed no tiene parámetros y devuelve un DataSet de .NET: el WSDL no describe sus campos
 * (es un <s:any>), así que SoapClient lo entrega como un TEXTO XML en ISOCodesDetailedResult->any.
 * Ese texto tiene DOS elementos raíz (el esquema xs:schema y los datos diffgr:diffgram): no es un documento XML
 * válido por sí solo. Lo envolvemos en un elemento raíz y lo leemos con SimpleXML.
 *
 * Ejecútalo en la terminal (php probarClienteSoap.php) o en el navegador. NECESITA INTERNET; sin conexión
 * avisa y termina. Respuesta real de ejemplo: datos/respuesta-ISOCodesDetailed.xml.
 * Salida esperada (diciembre de 2026):
 *   Segunda divisa: ARS
 *   AED : UAE dirham
 *   ARS : Argentine peso
 *   ... (30 divisas)
 */
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    header('Content-Type: text/plain; charset=UTF-8');
}

const URL_WSDL = 'https://api.cba.am/exchangerates.asmx?WSDL';
const NS_DIFFGRAM = 'urn:schemas-microsoft-com:xml-diffgram-v1';

try {
    $cliente = new SoapClient(URL_WSDL, ['cache_wsdl' => WSDL_CACHE_NONE, 'connection_timeout' => 10]);
    $respuesta = $cliente->ISOCodesDetailed();                // sin parámetros
} catch (SoapFault $fault) {
    error_log('Error SOAP: ' . $fault->getMessage());
    exit('No se puede consultar el servicio del Banco Central de Armenia. ¿Hay conexión a Internet?' . PHP_EOL);
}

// 1.- El XML de la respuesta, como texto
$cadena = $respuesta->ISOCodesDetailedResult->any;

// 2.- Le ponemos un elemento raíz para que sea un documento válido y lo leemos
$xml = simplexml_load_string('<raiz>' . $cadena . '</raiz>');
if ($xml === false) {
    exit('La respuesta del servicio no es un XML válido.' . PHP_EOL);
}

// 3.- Los datos están en diffgr:diffgram (con espacio de nombres) -> DocumentElement (sin él) -> ISOCodes
$tabla = $xml->children(NS_DIFFGRAM)->diffgram->children()->DocumentElement;

// Un valor cualquiera, como ejemplo de sintaxis
echo 'Segunda divisa: ', $tabla->ISOCodes[1]->ISO, PHP_EOL;

foreach ($tabla->ISOCodes as $iso) {
    echo $iso->ISO, ' : ', $iso->DescriptionEN, PHP_EOL;
}
echo 'FIN', PHP_EOL;
