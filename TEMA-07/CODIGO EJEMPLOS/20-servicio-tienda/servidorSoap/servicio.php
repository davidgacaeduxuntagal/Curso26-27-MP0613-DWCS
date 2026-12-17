<?php
/*
 * servidorSoap/servicio.php — El servicio web de la tienda SIN WSDL (uri "urn:tienda").
 *
 * Arráncalo desde la carpeta del proyecto:   php -S 127.0.0.1:8000 -t servidorSoap
 * Cliente: public/cliente.php (desde otra terminal o desde otro servidor: php -S 127.0.0.1:8001 -t public).
 * Necesita la base de datos "proyecto" (carpeta datos/ de los ejemplos).
 */
declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use Clases\Operaciones;

if (PHP_SAPI === 'cli') {
    echo 'Este fichero es un servicio web: arráncalo con "php -S 127.0.0.1:8000 -t servidorSoap".', PHP_EOL;
    return;
}

ini_set('display_errors', '0');                              // los errores, al registro: nunca dentro del XML

$servidor = new SoapServer(null, ['uri' => 'urn:tienda']);
$servidor->setClass(Operaciones::class);
$servidor->handle();
