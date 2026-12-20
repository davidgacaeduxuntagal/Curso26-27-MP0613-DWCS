<?php
/*
 * servidorSoap/servidor.php — El servicio de Clases\Operaciones con el WSDL generado por php2wsdl (servicio.wsdl).
 *
 * Arráncalo desde la carpeta del proyecto:   php -S 127.0.0.1:8000 -t servidorSoap
 * WSDL:   http://127.0.0.1:8000/servidor.php?wsdl   (sirve servicio.wsdl con la dirección real de este script)
 * Cliente: public/consumir.php, desde otra terminal o desde otro servidor (php -S 127.0.0.1:8001 -t public).
 */
declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use Clases\Operaciones;

if (PHP_SAPI === 'cli') {
    echo 'Este fichero es un servicio web: arráncalo con "php -S 127.0.0.1:8000 -t servidorSoap".', PHP_EOL;
    return;
}

ini_set('display_errors', '0');                              // los errores, al registro: nunca dentro del XML
$rutaWsdl = __DIR__ . '/servicio.wsdl';

if (isset($_GET['wsdl'])) {
    header('Content-Type: text/xml; charset=UTF-8');
    // Solo cambiamos la dirección (location): el espacio de nombres del WSDL tiene que seguir siendo el mismo
    $miUrl = 'http://' . $_SERVER['HTTP_HOST'] . $_SERVER['SCRIPT_NAME'];
    echo str_replace('location="http://127.0.0.1:8000/servidor.php"', 'location="' . $miUrl . '"',
        (string) file_get_contents($rutaWsdl));
    exit;
}

$servidor = new SoapServer($rutaWsdl, ['cache_wsdl' => WSDL_CACHE_NONE]);
$servidor->setClass(Operaciones::class);
$servidor->handle();
