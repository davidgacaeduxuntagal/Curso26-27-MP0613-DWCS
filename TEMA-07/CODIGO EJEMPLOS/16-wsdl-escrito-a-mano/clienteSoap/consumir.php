<?php
/*
 * clienteSoap/consumir.php — Cliente del servicio de Operaciones a partir de su WSDL.
 *
 * Con WSDL basta la dirección del documento: SoapClient lee en él las operaciones, los parámetros, sus tipos y la
 * dirección del servicio. El servidor (../servidorSoap/servidorW.php) tiene que estar arrancado:
 *     cd servidorSoap  &&  php -S 127.0.0.1:8000
 * Y el cliente, en otra terminal (php consumir.php) o en otro servidor (php -S 127.0.0.1:8001 en esta carpeta).
 * La variable de entorno URL_WSDL permite cambiar la dirección sin tocar el código.
 *
 * Salida esperada:
 *   Operaciones: float resta(float $a, float $b) | float suma(float $a, float $b) | string saludo(string $texto)
 *   suma(20, 40) = 60
 *   __soapCall('suma', [12, 45]) = 57
 *   suma('7', 'tres') = 7   <- el cliente convierte los tipos según el WSDL SIN AVISAR: valida antes de llamar
 *   ¡Hola Manolo!
 */
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    header('Content-Type: text/plain; charset=UTF-8');
}

$urlWsdl = getenv('URL_WSDL') ?: 'http://127.0.0.1:8000/servidorW.php?wsdl';

try {
    $cliente = new SoapClient($urlWsdl, ['cache_wsdl' => WSDL_CACHE_NONE, 'connection_timeout' => 5]);

    echo 'Operaciones: ', implode(' | ', $cliente->__getFunctions()), PHP_EOL;
    echo 'suma(20, 40) = ', $cliente->suma(20, 40), PHP_EOL;
    echo "__soapCall('suma', [12, 45]) = ", $cliente->__soapCall('suma', [12, 45]), PHP_EOL;
    echo "suma('7', 'tres') = ", $cliente->suma('7', 'tres'), PHP_EOL;
    echo $cliente->saludo('Manolo'), PHP_EOL;
} catch (SoapFault $fault) {
    error_log('Error SOAP: ' . $fault->getMessage());
    exit("No se puede usar el servicio ($urlWsdl). ¿Está arrancado?" . PHP_EOL);
}
