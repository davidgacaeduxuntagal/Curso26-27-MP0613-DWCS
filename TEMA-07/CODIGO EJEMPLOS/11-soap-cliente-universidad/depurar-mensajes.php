<?php
/*
 * depurar-mensajes.php — La opción trace: ver los mensajes SOAP que se envían y se reciben.
 *
 * Ejecútalo en la terminal (php depurar-mensajes.php) o en el navegador. NECESITA INTERNET.
 * Con 'trace' => true, después de cada llamada puedes leer:
 *   __getLastRequestHeaders()  cabeceras HTTP de la petición (POST, Content-Type, SOAPAction...)
 *   __getLastRequest()         el sobre SOAP enviado
 *   __getLastResponseHeaders() cabeceras HTTP de la respuesta (HTTP/1.1 200 OK, Content-Type...)
 *   __getLastResponse()        el sobre SOAP recibido
 * Pide las titulaciones del curso 2025 en valenciano ('va'): fíjate en cómo viajan los dos parámetros.
 */
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    header('Content-Type: text/plain; charset=UTF-8');
}

const URL_WSDL = 'https://cvnet.cpd.ua.es/servicioweb/publicos/pub_gestdocente.asmx?wsdl';

/** Devuelve el XML con sangría para que se lea mejor (si no es XML, lo devuelve tal cual). */
function xmlBonito(string $xml): string
{
    $documento = new DOMDocument();
    $documento->preserveWhiteSpace = false;
    $documento->formatOutput = true;
    return @$documento->loadXML($xml) ? $documento->saveXML($documento->documentElement) : $xml;
}

try {
    $cliente = new SoapClient(URL_WSDL, [
        'cache_wsdl' => WSDL_CACHE_NONE,
        'connection_timeout' => 10,
        'trace' => true,                                     // guarda los últimos mensajes (solo para depurar)
    ]);
    $cliente->wstitulosuni(['plengua' => 'va', 'pcurso' => '2025']);
} catch (SoapFault $fault) {
    error_log('Error SOAP: ' . $fault->getMessage());
    exit('No se puede consultar el servicio. ¿Hay conexión a Internet?' . PHP_EOL);
}

echo "===== Cabeceras HTTP de la petición =====\n", $cliente->__getLastRequestHeaders(), PHP_EOL;
echo "===== Petición SOAP =====\n", xmlBonito($cliente->__getLastRequest()), PHP_EOL, PHP_EOL;
echo "===== Cabeceras HTTP de la respuesta =====\n", $cliente->__getLastResponseHeaders(), PHP_EOL;
$respuesta = xmlBonito($cliente->__getLastResponse());
echo "===== Respuesta SOAP (primeras 25 líneas) =====\n";
echo implode(PHP_EOL, array_slice(explode("\n", $respuesta), 0, 25)), PHP_EOL, '...', PHP_EOL;
