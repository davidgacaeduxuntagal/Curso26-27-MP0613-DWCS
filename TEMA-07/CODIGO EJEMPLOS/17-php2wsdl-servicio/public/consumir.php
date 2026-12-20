<?php
/*
 * public/consumir.php — Cliente del servicio de Operaciones a partir del WSDL generado con php2wsdl.
 *
 * Con el servidor arrancado (php -S 127.0.0.1:8000 -t servidorSoap), ejecútalo en otra terminal
 * (php public/consumir.php) o desde otro servidor (php -S 127.0.0.1:8001 -t public).
 * La variable de entorno URL_WSDL permite cambiar la dirección del WSDL sin tocar el código.
 * Salida esperada:
 *   float resta(float $a, float $b)
 *   float suma(float $a, float $b)
 *   string saludo(string $texto)
 *   suma(20, 40) = 60
 *   __soapCall('suma', [12, 45]) = 57
 *   ¡Hola Manolo!
 */
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    header('Content-Type: text/plain; charset=UTF-8');
}

$urlWsdl = getenv('URL_WSDL') ?: 'http://127.0.0.1:8000/servidor.php?wsdl';

try {
    $cliente = new SoapClient($urlWsdl, ['cache_wsdl' => WSDL_CACHE_NONE, 'connection_timeout' => 5]);

    echo implode(PHP_EOL, $cliente->__getFunctions()), PHP_EOL;          // las operaciones que ofrece
    echo 'suma(20, 40) = ', $cliente->suma(20, 40), PHP_EOL;              // una forma de llamar
    echo "__soapCall('suma', [12, 45]) = ", $cliente->__soapCall('suma', [12, 45]), PHP_EOL;   // otra
    echo $cliente->saludo('Manolo'), PHP_EOL;
} catch (SoapFault $fault) {
    error_log('Error SOAP: ' . $fault->getMessage());
    exit("No se puede usar el servicio ($urlWsdl). ¿Está arrancado?" . PHP_EOL);
}
