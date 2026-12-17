<?php
/*
 * servidorSoap/servicioW.php — El servicio web de la tienda CON WSDL (servicio.wsdl, generado con php2wsdl).
 *
 * Arráncalo desde la carpeta del proyecto:   php -S 127.0.0.1:8000 -t servidorSoap
 * WSDL:      http://127.0.0.1:8000/servicioW.php?wsdl   (con la dirección real de este script)
 * Clientes:  public/clienteW.php y public/clienteW2.php
 */
declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use Clases\Operaciones;

if (PHP_SAPI === 'cli') {
    echo 'Este fichero es un servicio web: arráncalo con "php -S 127.0.0.1:8000 -t servidorSoap".', PHP_EOL;
    return;
}

ini_set('display_errors', '0');
$rutaWsdl = __DIR__ . '/servicio.wsdl';

if (isset($_GET['wsdl'])) {
    // Solo cambiamos la dirección (location); el espacio de nombres del WSDL no se toca
    $miUrl = 'http://' . $_SERVER['HTTP_HOST'] . $_SERVER['SCRIPT_NAME'];
    header('Content-Type: text/xml; charset=UTF-8');
    echo str_replace('location="http://127.0.0.1:8000/servicioW.php"', 'location="' . $miUrl . '"',
        (string) file_get_contents($rutaWsdl));
    exit;
}

$servidor = new SoapServer($rutaWsdl, ['cache_wsdl' => WSDL_CACHE_NONE]);
$servidor->setClass(Operaciones::class);
$servidor->handle();
