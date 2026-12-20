<?php
/*
 * public/generar.php — Genera las clases PHP de un cliente SOAP a partir del WSDL de un servicio.
 *
 * Herramienta: wsdltophp/packagegenerator (composer require --dev wsdltophp/packagegenerator). Lee el WSDL de la
 * Universidad de Alicante y escribe en src/UA (espacio de nombres Clases\UA):
 *   ServiceType/Service.php  la clase con un método por cada operación (wstitulosuni(), wsagrupaciones()...)
 *   StructType/*.php         una clase por cada tipo complejo (Wstitulosuni, ClaseTitulosUni...), con getters/setters
 *   ArrayType/*.php          las listas (ArrayOfClaseTitulosUni), que se recorren con foreach
 *   ClassMap.php             la correspondencia tipo del WSDL -> clase PHP (la opción classmap de SoapClient)
 * Las clases ya están generadas: solo hace falta volver a ejecutarlo si cambia el WSDL.
 *
 * Ejecútalo en la terminal desde esta carpeta:  php generar.php   (tarda unos 20 segundos)
 * NECESITA INTERNET para leer el WSDL (también puedes darle la copia local de la carpeta 11: datos/pub_gestdocente.wsdl).
 * Es una herramienta de desarrollo: no la dejes publicada en el servidor web.
 */
declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use WsdlToPhp\PackageGenerator\ConfigurationReader\GeneratorOptions;
use WsdlToPhp\PackageGenerator\Generator\Generator;

if (PHP_SAPI !== 'cli') {
    exit('Ejecuta este script en la terminal: php generar.php');
}

$opciones = GeneratorOptions::instance();
$opciones
    ->setOrigin('https://cvnet.cpd.ua.es/servicioweb/publicos/pub_gestdocente.asmx?wsdl')   // el WSDL
    ->setDestination(__DIR__ . '/../src/UA')       // carpeta donde se escriben las clases
    ->setNamespace('Clases\UA')                    // su espacio de nombres (Clases\ -> src/ en composer.json)
    ->setNamespaceDictatesDirectories(false)       // no crear las carpetas Clases/UA dentro de src/UA
    ->setSrcDirname('')                            // ni una carpeta src/ dentro de la de destino
    ->setGatherMethods('none')                     // todas las operaciones en una sola clase: ServiceType\Service
    ->setStandalone(false)                         // forma parte de ESTE proyecto (no crea otro composer.json)
    ->setGenerateTutorialFile(false)
    ->setComposerName('mp0613/ua');

try {
    (new Generator($opciones))->generatePackage();
    echo 'Clases generadas en src/UA', PHP_EOL;
} catch (Throwable $e) {
    exit('No se han podido generar las clases: ' . $e->getMessage() . PHP_EOL);
}
