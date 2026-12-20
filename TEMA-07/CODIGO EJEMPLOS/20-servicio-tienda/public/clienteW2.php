<?php
/*
 * public/clienteW2.php — Cliente de prueba del servicio de la tienda con las clases generadas a partir del WSDL
 * (src/Cliente, creadas por generarClases.php). Así usaría nuestro servicio otra aplicación que solo tenga el WSDL.
 *
 * Los métodos de Clases\Cliente\ServiceType\Service se llaman como las operaciones y devuelven false si hay un
 * error (la SoapFault se lee con getLastError()). Los productos llegan como objetos Clases_Producto (getters).
 * Con el servicio arrancado (php -S 127.0.0.1:8000 -t servidorSoap), ejecútalo en otra terminal:
 *     php public/clienteW2.php
 * La variable de entorno URL_WSDL permite cambiar la dirección sin tocar el código.
 * Salida esperada:
 *   PVP del producto 13: 99,90 €
 *   Familias: CAMARA, CONSOL, ...
 *   Unidades del producto 13 en la tienda 2: 2
 *   Productos de la familia MP3: Archos Clipper MP3 2GB negro (26,70 €), ...
 *   Error esperado: No existe la familia XXX.
 *
 * Para depurar con Xdebug el servicio cuando lo llama este cliente, se puede enviar la cookie de Xdebug en cada
 * petición: $servicio->getSoapClient()->__setCookie('XDEBUG_SESSION', 'VSCODE'); (con xdebug.start_with_request=trigger).
 */
declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use Clases\Cliente\ClassMap;
use Clases\Cliente\ServiceType\Service;
use WsdlToPhp\PackageBase\AbstractSoapClientBase;

if (PHP_SAPI !== 'cli') {
    header('Content-Type: text/plain; charset=UTF-8');
}

$urlWsdl = getenv('URL_WSDL') ?: 'http://127.0.0.1:8000/servicioW.php?wsdl';
$codP = 13;
$codT = 2;
$codF = 'MP3';

/** Mensaje del último error de una operación del servicio generado. */
function ultimoError(Service $servicio): string
{
    $errores = $servicio->getLastError();
    $fault = end($errores);
    return $fault instanceof SoapFault ? $fault->getMessage() : 'error desconocido';
}

try {
    $servicio = new Service([
        AbstractSoapClientBase::WSDL_URL => $urlWsdl,
        AbstractSoapClientBase::WSDL_CLASSMAP => ClassMap::get(),
        AbstractSoapClientBase::WSDL_CACHE_WSDL => WSDL_CACHE_NONE,
        AbstractSoapClientBase::WSDL_CONNECTION_TIMEOUT => 5,
    ]);
} catch (SoapFault $fault) {
    error_log('Error SOAP: ' . $fault->getMessage());
    exit("No se puede leer el WSDL ($urlWsdl). ¿Está arrancado el servicio?" . PHP_EOL);
}

$pvp = $servicio->getPvp($codP);
if ($pvp === false) {
    exit('No se puede usar el servicio: ' . ultimoError($servicio) . PHP_EOL);
}
echo "PVP del producto $codP: ", number_format($pvp, 2, ',', '.'), ' €', PHP_EOL;

echo 'Familias: ', implode(', ', $servicio->getFamilias() ?: []), PHP_EOL;
echo "Unidades del producto $codP en la tienda $codT: ", $servicio->getStock($codP, $codT), PHP_EOL;

$productos = $servicio->getProductos($codF) ?: [];
echo "Productos de la familia $codF: ", implode(', ', array_map(
    fn($p) => $p->getNombre() . ' (' . number_format($p->getPvp(), 2, ',', '.') . ' €)', $productos)), PHP_EOL;

if ($servicio->getProductosFamilia('XXX') === false) {
    echo 'Error esperado: ', ultimoError($servicio), PHP_EOL;
}
