<?php
/*
 * prueba-operaciones.php — El servicio de Operaciones (carpeta 16) y su cliente en el mismo script, sin HTTP.
 *
 * Ejecútalo en la terminal (php prueba-operaciones.php) o, mejor, en el depurador de VS Code: pon un punto de
 * ruptura en "$cliente->suma(...)" y entra con F11: llegarás al método suma() de la clase Operaciones.
 * Prueba el servicio sin WSDL (como en la carpeta 15) y con el WSDL escrito a mano (operaciones.wsdl).
 * ¿Por qué no basta un solo "php -S"? Porque atiende las peticiones de una en una: una página que llama a un
 * servicio del MISMO servidor se queda esperando para siempre. Las dos soluciones: dos servidores en dos puertos
 * (lo normal para probar en el navegador) o este cliente local (para depurar y para las pruebas automáticas).
 * Salida esperada:
 *   Sin WSDL: suma 80, resta 22, ¡Hola Manolo!
 *   Con WSDL: suma 80, resta 22, ¡Hola Manolo!
 *   Error: [SOAP-ENV:Client] Falta el nombre de la persona a la que saludar.
 *   Petición: <?xml version="1.0" ...
 */
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    header('Content-Type: text/plain; charset=UTF-8');
}

require __DIR__ . '/ClienteSoapLocal.php';
require __DIR__ . '/../16-wsdl-escrito-a-mano/servidorSoap/Operaciones.php';

// 1.- Sin WSDL: el servidor necesita la uri y el cliente la location (cualquiera: no se usa) y la misma uri
$servidor = new SoapServer(null, ['uri' => 'urn:operaciones']);
$servidor->setClass(Operaciones::class);
$cliente = new ClienteSoapLocal($servidor, null, ['location' => 'http://localhost/servidor.php', 'uri' => 'urn:operaciones']);
echo 'Sin WSDL: suma ', $cliente->suma(51, 29), ', resta ', $cliente->resta(51, 29), ', ', $cliente->saludo('Manolo'), PHP_EOL;

// 2.- Con WSDL: el mismo documento en el servidor y en el cliente
$wsdl = __DIR__ . '/../16-wsdl-escrito-a-mano/servidorSoap/operaciones.wsdl';
$servidor = new SoapServer($wsdl, ['cache_wsdl' => WSDL_CACHE_NONE]);
$servidor->setClass(Operaciones::class);
$cliente = new ClienteSoapLocal($servidor, $wsdl);
echo 'Con WSDL: suma ', $cliente->suma(51, 29), ', resta ', $cliente->resta(51, 29), ', ', $cliente->saludo('Manolo'), PHP_EOL;

// 3.- Los errores del servicio llegan como SoapFault, igual que por HTTP
try {
    $cliente->saludo('');
} catch (SoapFault $fault) {
    echo 'Error: [', $fault->faultcode, '] ', $fault->getMessage(), PHP_EOL;
}
echo 'Petición: ', $cliente->__getLastRequest(), PHP_EOL;
