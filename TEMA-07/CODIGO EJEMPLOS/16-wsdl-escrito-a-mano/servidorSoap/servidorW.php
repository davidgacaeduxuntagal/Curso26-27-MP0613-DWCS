<?php
/*
 * servidorSoap/servidorW.php — El servicio de Operaciones, ahora CON documento WSDL (operaciones.wsdl).
 *
 *  - GET  servidorW.php?wsdl  devuelve el WSDL, con <soap:address> cambiada por la dirección real de este script
 *                             (así funciona en cualquier equipo, puerto o carpeta).
 *  - POST servidorW.php       recibe un sobre SOAP y responde con otro (handle()).
 * Con WSDL, SoapServer ya no necesita la opción "uri": la saca del documento.
 *
 * Arráncalo desde esta carpeta:   php -S 127.0.0.1:8000
 * Míralo:   http://127.0.0.1:8000/servidorW.php?wsdl     Cliente: ../clienteSoap/consumir.php
 */
declare(strict_types=1);

require __DIR__ . '/Operaciones.php';

if (PHP_SAPI === 'cli') {
    echo 'Este fichero es un servicio web: arráncalo con "php -S 127.0.0.1:8000" en su carpeta.', PHP_EOL;
    return;
}

ini_set('display_errors', '0');                              // los errores, al registro: nunca dentro del XML
$rutaWsdl = __DIR__ . '/operaciones.wsdl';

if (isset($_GET['wsdl'])) {
    $miUrl = 'http://' . $_SERVER['HTTP_HOST'] . $_SERVER['SCRIPT_NAME'];
    header('Content-Type: text/xml; charset=UTF-8');
    echo str_replace('http://127.0.0.1:8000/servidorW.php', $miUrl, (string) file_get_contents($rutaWsdl));
    exit;
}

// WSDL_CACHE_NONE: mientras desarrollamos, que lea el WSDL cada vez (si no, los cambios tardan en notarse)
$servidor = new SoapServer($rutaWsdl, ['cache_wsdl' => WSDL_CACHE_NONE]);
$servidor->setClass(Operaciones::class);
$servidor->handle();
