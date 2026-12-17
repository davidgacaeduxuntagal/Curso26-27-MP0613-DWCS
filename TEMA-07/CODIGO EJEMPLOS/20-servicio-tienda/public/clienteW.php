<?php
/*
 * public/clienteW.php — Cliente de prueba del servicio de la tienda CON WSDL (servidorSoap/servicioW.php).
 *
 * Con WSDL basta la dirección del documento. Además, el WSDL dice los tipos: getProductos() devuelve una lista de
 * objetos (el tipo complejo Clases.Producto), que llegan como stdClass... o como objetos de una clase nuestra si
 * se usa la opción classmap (aquí, nuestra propia clase Clases\Producto).
 * Con el servicio arrancado (php -S 127.0.0.1:8000 -t servidorSoap), ejecútalo en otra terminal:
 *     php public/clienteW.php
 * La variable de entorno URL_WSDL permite cambiar la dirección sin tocar el código.
 * Salida esperada:
 *   Operaciones: float getPvp(int $codP) | int getStock(int $codP, int $codT) | ...
 *   PVP del producto 13: 99,90 €
 *   Productos de la familia CONSOL:
 *     -  1 3DSNG        Nintendo 3DS negro                   270,00 €  (Clases\Producto)
 *   ...
 */
declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use Clases\Producto;

if (PHP_SAPI !== 'cli') {
    header('Content-Type: text/plain; charset=UTF-8');
}

$urlWsdl = getenv('URL_WSDL') ?: 'http://127.0.0.1:8000/servicioW.php?wsdl';
$codP = 13;
$codT = 2;
$codF = 'CONSOL';

try {
    $cliente = new SoapClient($urlWsdl, [
        'cache_wsdl' => WSDL_CACHE_NONE,
        'connection_timeout' => 5,
        'classmap' => ['Clases.Producto' => Producto::class],   // tipo del WSDL -> clase PHP
    ]);

    echo 'Operaciones: ', implode(' | ', $cliente->__getFunctions()), PHP_EOL;
    echo "PVP del producto $codP: ", number_format($cliente->getPvp($codP), 2, ',', '.'), ' €', PHP_EOL;
    echo 'Familias: ', implode(', ', $cliente->getFamilias()), PHP_EOL;
    echo "Unidades del producto $codP en la tienda $codT: ", $cliente->getStock($codP, $codT), PHP_EOL;

    echo "Productos de la familia $codF:", PHP_EOL;
    foreach ($cliente->getProductos($codF) as $producto) {
        printf("  - %2d %-12s %-35s %8s €  (%s)\n", $producto->id, $producto->nombre_corto, $producto->nombre,
            number_format($producto->pvp, 2, ',', '.'), get_class($producto));
    }
} catch (SoapFault $fault) {
    error_log('Error SOAP: ' . $fault->getMessage());
    exit("No se puede usar el servicio ($urlWsdl): " . $fault->getMessage() . PHP_EOL);
}
