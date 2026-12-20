<?php
/*
 * public/generarDivisas.php — Genera en src/Divisas las clases del cliente del servicio de tipos de cambio del
 * Banco Central de Armenia (https://api.cba.am/exchangerates.asmx?WSDL), con wsdltophp/packagegenerator.
 *
 * Las clases ya están generadas; vuelve a ejecutarlo solo si cambia el WSDL. En la terminal, desde esta carpeta:
 *     php generarDivisas.php
 * NECESITA INTERNET. Es una herramienta de desarrollo: no la dejes publicada en el servidor web.
 */
declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use WsdlToPhp\PackageGenerator\ConfigurationReader\GeneratorOptions;
use WsdlToPhp\PackageGenerator\Generator\Generator;

if (PHP_SAPI !== 'cli') {
    exit('Ejecuta este script en la terminal: php generarDivisas.php');
}

$opciones = GeneratorOptions::instance();
$opciones
    ->setOrigin('https://api.cba.am/exchangerates.asmx?WSDL')
    ->setDestination(__DIR__ . '/../src/Divisas')
    ->setNamespace('Clases\Divisas')
    ->setNamespaceDictatesDirectories(false)
    ->setSrcDirname('')
    ->setGatherMethods('none')                     // una sola clase con todas las operaciones: ServiceType\Service
    ->setStandalone(false)
    ->setGenerateTutorialFile(false)
    ->setComposerName('mp0613/divisas');

try {
    (new Generator($opciones))->generatePackage();
    echo 'Clases generadas en src/Divisas', PHP_EOL;
} catch (Throwable $e) {
    exit('No se han podido generar las clases: ' . $e->getMessage() . PHP_EOL);
}
