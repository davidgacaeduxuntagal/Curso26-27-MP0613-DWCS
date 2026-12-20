<?php
/*
 * public/generarClases.php — Paso 2: genera en src/Cliente las clases PHP de un cliente del servicio a partir de
 * servidorSoap/servicio.wsdl (wsdltophp/packagegenerator). Lo que se hace con el WSDL de cualquier servicio ajeno,
 * aplicado al nuestro: quien use el servicio solo necesita el WSDL.
 *
 * En la terminal, desde esta carpeta (después de generarWsdl.php):   php generarClases.php
 * Lee el WSDL del fichero, así que no hace falta tener el servicio arrancado. Crea:
 *   src/Cliente/ServiceType/Service.php   getPvp(), getStock(), getFamilias(), getProductosFamilia(), getProductos()
 *   src/Cliente/StructType/ClasesProducto.php   el tipo Clases.Producto del WSDL
 *   src/Cliente/ClassMap.php
 */
declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use WsdlToPhp\PackageGenerator\ConfigurationReader\GeneratorOptions;
use WsdlToPhp\PackageGenerator\Generator\Generator;

if (PHP_SAPI !== 'cli') {
    exit('Ejecuta este script en la terminal: php generarClases.php');
}

$opciones = GeneratorOptions::instance();
$opciones
    ->setOrigin(__DIR__ . '/../servidorSoap/servicio.wsdl')
    ->setDestination(__DIR__ . '/../src/Cliente')
    ->setNamespace('Clases\Cliente')
    ->setNamespaceDictatesDirectories(false)
    ->setSrcDirname('')
    ->setGatherMethods('none')                     // una sola clase con todas las operaciones: ServiceType\Service
    ->setStandalone(false)
    ->setGenerateTutorialFile(false)
    ->setComposerName('mp0613/cliente-tienda');

try {
    (new Generator($opciones))->generatePackage();
    echo 'Clases generadas en src/Cliente', PHP_EOL;
} catch (Throwable $e) {
    exit('No se han podido generar las clases: ' . $e->getMessage() . PHP_EOL);
}
