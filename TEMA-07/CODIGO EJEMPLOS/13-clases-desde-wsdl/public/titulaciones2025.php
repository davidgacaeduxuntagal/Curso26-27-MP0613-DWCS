<?php
/*
 * public/titulaciones2025.php — Usar las clases generadas a partir del WSDL (src/UA).
 *
 * Hace lo mismo que probarClienteSoap.php de la carpeta 11, pero en lugar de arrays y objetos stdClass usa
 * clases con nombre: el editor autocompleta los métodos y los tipos se comprueban.
 *   - la petición es un objeto Wstitulosuni (plengua, pcurso);
 *   - la respuesta, un WstitulosuniResponse; getWstitulosuniResult() da un ArrayOfClaseTitulosUni, que se recorre
 *     con foreach y contiene objetos ClaseTitulosUni (getCodigo(), getNombre()...).
 * Si no se puede leer el WSDL, el constructor lanza SoapFault (como new SoapClient). En cambio, los métodos de
 * las operaciones NO la lanzan: devuelven false y el error se lee con getLastError().
 *
 * Ejecútalo en la terminal (php titulaciones2025.php) o en el navegador (php -S 127.0.0.1:8000 -t public).
 * NECESITA INTERNET. Salida esperada (diciembre de 2026):
 *   Clases\UA\StructType\WstitulosuniResponse: 131 titulaciones
 *   C001  GRADO EN GEOGRAFÍA Y ORDENACIÓN DEL TERRITORIO
 */
declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use Clases\UA\ClassMap;
use Clases\UA\ServiceType\Service;
use Clases\UA\StructType\Wstitulosuni;
use WsdlToPhp\PackageBase\AbstractSoapClientBase;

if (PHP_SAPI !== 'cli') {
    header('Content-Type: text/plain; charset=UTF-8');
}

const ERROR = 'No se puede consultar el servicio de la Universidad de Alicante. ¿Hay conexión a Internet?' . PHP_EOL;

try {
    // Las opciones de SoapClient se dan con las constantes WSDL_* de la clase base
    $servicio = new Service([
        AbstractSoapClientBase::WSDL_URL => 'https://cvnet.cpd.ua.es/servicioweb/publicos/pub_gestdocente.asmx?wsdl',
        AbstractSoapClientBase::WSDL_CLASSMAP => ClassMap::get(),      // tipo del WSDL -> clase PHP
        AbstractSoapClientBase::WSDL_CACHE_WSDL => WSDL_CACHE_NONE,
        AbstractSoapClientBase::WSDL_CONNECTION_TIMEOUT => 10,
    ]);
} catch (SoapFault $fault) {
    error_log('Error SOAP: ' . $fault->getMessage());
    exit(ERROR);
}

$peticion = new Wstitulosuni('es', '2025');
$titulos = $servicio->wstitulosuni($peticion);

if ($titulos === false) {
    // getLastError() guarda la SoapFault de cada método: el detalle al registro, un mensaje claro al usuario
    $errores = $servicio->getLastError();
    $fault = reset($errores);
    error_log('Error SOAP: ' . ($fault instanceof SoapFault ? $fault->getMessage() : 'desconocido'));
    exit(ERROR);
}

$lista = $titulos->getWstitulosuniResult();
echo get_class($titulos), ': ', count($lista ?? []), ' titulaciones', PHP_EOL;
foreach ($lista ?? [] as $i => $titulo) {
    if ($i >= 5) {
        break;
    }
    printf("%-5s %s\n", $titulo->getCodigo(), $titulo->getNombre());
}
