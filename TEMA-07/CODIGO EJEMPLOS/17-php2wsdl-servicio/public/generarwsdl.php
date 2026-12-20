<?php
/*
 * public/generarwsdl.php — Genera servidorSoap/servicio.wsdl a partir de los comentarios de Clases\Operaciones.
 *
 * Herramienta: php2wsdl (composer require php2wsdl/php2wsdl). Ejecútalo en la terminal desde esta carpeta:
 *     php generarwsdl.php
 * Hay que volver a ejecutarlo cada vez que cambien los métodos del servicio. Revisa el WSDL que genera antes de
 * publicarlo. El segundo parámetro de PHPClass2WSDL es la dirección del servicio: va a <soap:address> y también
 * se usa como espacio de nombres (targetNamespace). Es una herramienta de desarrollo: no la publiques.
 */
declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use Clases\Operaciones;
use PHP2WSDL\PHPClass2WSDL;

if (PHP_SAPI !== 'cli') {
    exit('Ejecuta este script en la terminal: php generarwsdl.php');
}

$urlServicio = 'http://127.0.0.1:8000/servidor.php';         // donde se arranca el servidor (ver servidor.php)

$generador = new PHPClass2WSDL(Operaciones::class, $urlServicio);   // Operaciones::class es "Clases\Operaciones"
$generador->generateWSDL(true);                              // true: solo los métodos con @soap
$generador->save(__DIR__ . '/../servidorSoap/servicio.wsdl');
echo 'WSDL generado en servidorSoap/servicio.wsdl', PHP_EOL;
