<?php
/*
 * public/generarWsdl.php — Paso 1: genera servidorSoap/servicio.wsdl a partir de los comentarios de
 * Clases\Operaciones (php2wsdl).
 *
 * En la terminal, desde esta carpeta:   php generarWsdl.php
 * Vuelve a ejecutarlo cada vez que cambies las operaciones del servicio (y después generarClases.php).
 * La dirección es la del servicio con WSDL arrancado con "php -S 127.0.0.1:8000 -t servidorSoap"; si usas Apache,
 * cámbiala (por ejemplo http://localhost/tienda/servidorSoap/servicioW.php).
 */
declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use Clases\Operaciones;
use PHP2WSDL\PHPClass2WSDL;

if (PHP_SAPI !== 'cli') {
    exit('Ejecuta este script en la terminal: php generarWsdl.php');
}

$urlServicio = 'http://127.0.0.1:8000/servicioW.php';

$generador = new PHPClass2WSDL(Operaciones::class, $urlServicio);
$generador->generateWSDL(true);
$generador->save(__DIR__ . '/../servidorSoap/servicio.wsdl');
echo 'WSDL generado en servidorSoap/servicio.wsdl', PHP_EOL;
