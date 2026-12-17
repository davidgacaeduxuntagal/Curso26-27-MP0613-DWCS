<?php
/*
 * pruebas/probar-servicio.php — Prueba el servicio de la tienda (Clases\Operaciones) y un cliente en el MISMO
 * proceso, sin servidor web, con ClienteSoapLocal: sin WSDL y con el WSDL generado (servidorSoap/servicio.wsdl).
 *
 * Ejecútalo en la terminal desde la carpeta del proyecto:   php pruebas/probar-servicio.php
 * o en el depurador de VS Code, entrando con F11 desde la llamada del cliente hasta el método del servicio.
 * Necesita la base de datos "proyecto". Cada línea dice qué se esperaba; al final, cuántas pruebas fallan.
 */
declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/ClienteSoapLocal.php';

use Clases\Operaciones;

if (PHP_SAPI !== 'cli') {
    header('Content-Type: text/plain; charset=UTF-8');
}

$fallos = 0;

/** Comprueba que una llamada devuelve lo esperado (o que lanza una SoapFault con ese mensaje). */
function comprobar(string $descripcion, callable $llamada, mixed $esperado): void
{
    global $fallos;
    try {
        $obtenido = $llamada();
    } catch (SoapFault $fault) {
        $obtenido = '[' . $fault->faultcode . '] ' . $fault->getMessage();
    }
    $bien = $obtenido == $esperado;
    $fallos += $bien ? 0 : 1;
    echo $bien ? 'ok    ' : 'FALLO ', $descripcion, ' => ', is_array($obtenido) ? implode(', ', $obtenido) : $obtenido, PHP_EOL;
}

$servidor = new SoapServer(null, ['uri' => 'urn:tienda']);
$servidor->setClass(Operaciones::class);
$sinWsdl = new ClienteSoapLocal($servidor, null, ['location' => 'http://127.0.0.1:8000/servicio.php', 'uri' => 'urn:tienda']);

$wsdl = __DIR__ . '/../servidorSoap/servicio.wsdl';
$servidorW = new SoapServer($wsdl, ['cache_wsdl' => WSDL_CACHE_NONE]);
$servidorW->setClass(Operaciones::class);
$conWsdl = new ClienteSoapLocal($servidorW, $wsdl);

foreach (['sin WSDL' => $sinWsdl, 'con WSDL' => $conWsdl] as $modo => $c) {
    echo "--- $modo", PHP_EOL;
    comprobar('getPvp(13)', fn() => $c->getPvp(13), 99.9);
    comprobar('getStock(13, 2)', fn() => $c->getStock(13, 2), 2);
    comprobar('getStock(13, 1) (sin fila en stocks)', fn() => $c->getStock(13, 1), 0);
    comprobar('getFamilias() (cuántas)', fn() => count($c->getFamilias()), 15);
    comprobar("getProductosFamilia('consol')", fn() => $c->getProductosFamilia('consol'),
        ['Nintendo 3DS negro', 'PS3 con disco duro de 320GB']);
    comprobar("getProductos('CONSOL')[0]->nombre_corto", fn() => $c->getProductos('CONSOL')[0]->nombre_corto, '3DSNG');
    comprobar('getPvp(999)', fn() => $c->getPvp(999), '[SOAP-ENV:Client] No existe el producto 999.');
    comprobar('getStock(13, 99)', fn() => $c->getStock(13, 99), '[SOAP-ENV:Client] No existe la tienda 99.');
    comprobar("getProductos('<script>')", fn() => $c->getProductos('<script>'),
        '[SOAP-ENV:Client] El código de familia no es válido.');
}
// Sin WSDL el cliente envía lo que le demos: el servicio tiene que validar
comprobar("sin WSDL: getPvp('abc')", fn() => $sinWsdl->getPvp('abc'),
    '[SOAP-ENV:Client] El código de producto debe ser un número entero positivo.');
// Con WSDL, el cliente convierte 'abc' en el entero 0 SIN AVISAR (el WSDL dice xsd:int): también lo rechaza el servicio
comprobar("con WSDL: getPvp('abc')", fn() => $conWsdl->getPvp('abc'),
    '[SOAP-ENV:Client] El código de producto debe ser un número entero positivo.');

echo PHP_EOL, $fallos === 0 ? 'Todas las pruebas son correctas.' : "Pruebas que fallan: $fallos", PHP_EOL;
