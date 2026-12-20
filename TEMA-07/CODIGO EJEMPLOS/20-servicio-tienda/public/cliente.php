<?php
/*
 * public/cliente.php — Cliente de prueba del servicio de la tienda SIN WSDL (servidorSoap/servicio.php).
 *
 * Sin WSDL hay que dar la dirección (location) y el espacio de nombres (uri) del servicio, y los parámetros van
 * por POSICIÓN (las claves de los arrays de __soapCall no se usan).
 * Con el servicio arrancado (php -S 127.0.0.1:8000 -t servidorSoap), ejecútalo en otra terminal:
 *     php public/cliente.php
 * o en el navegador desde otro servidor (php -S 127.0.0.1:8001 -t public). La variable de entorno URL_SERVICIO
 * permite cambiar la dirección sin tocar el código.
 * Salida esperada:
 *   PVP del producto 13: 99,90 €
 *   Familias: CAMARA, CONSOL, EBOOK, IMPRES, ...
 *   Productos de la familia CONSOL: Nintendo 3DS negro, ...
 *   Unidades del producto 13 en la tienda 2: 2
 *   Error esperado: [SOAP-ENV:Client] No existe el producto 999.
 */
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    header('Content-Type: text/plain; charset=UTF-8');
}

$url = getenv('URL_SERVICIO') ?: 'http://127.0.0.1:8000/servicio.php';
$codP = 13;
$codT = 2;
$codF = 'CONSOL';

try {
    $cliente = new SoapClient(null, ['location' => $url, 'uri' => 'urn:tienda', 'connection_timeout' => 5]);

    $pvp = $cliente->__soapCall('getPvp', [$codP]);
    echo "PVP del producto $codP: ", number_format($pvp, 2, ',', '.'), ' €', PHP_EOL;

    $familias = $cliente->__soapCall('getFamilias', []);
    echo 'Familias: ', implode(', ', $familias), PHP_EOL;

    $productos = $cliente->getProductosFamilia($codF);          // también se puede llamar así
    echo "Productos de la familia $codF: ", implode(', ', $productos), PHP_EOL;

    $unidades = $cliente->getStock($codP, $codT);
    echo "Unidades del producto $codP en la tienda $codT: $unidades", PHP_EOL;
} catch (SoapFault $fault) {
    error_log('Error SOAP: ' . $fault->getMessage());
    exit("No se puede usar el servicio ($url): " . $fault->getMessage() . PHP_EOL);
}

// Los errores de la petición llegan como SoapFault con el código Client
try {
    $cliente->getPvp(999);
} catch (SoapFault $fault) {
    echo 'Error esperado: [', $fault->faultcode, '] ', $fault->getMessage(), PHP_EOL;
}
