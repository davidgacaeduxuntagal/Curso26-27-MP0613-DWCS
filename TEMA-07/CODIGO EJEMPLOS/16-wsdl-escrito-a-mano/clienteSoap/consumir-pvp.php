<?php
/*
 * clienteSoap/consumir-pvp.php — Cliente del servicio getPVP (../servidorSoap/getPVP.php, WSDL escrito a mano).
 *
 * Con el servicio arrancado (cd servidorSoap && php -S 127.0.0.1:8000), ejecútalo en otra terminal:
 *     php consumir-pvp.php            (o en el navegador desde otro servidor: php -S 127.0.0.1:8001)
 * Muestra el PVP de tres productos y lo que llega cuando el código no existe (una SoapFault "Client").
 * Con 'trace' guarda los mensajes: son los de ../ejemplos-wsdl/peticion-getPVP.xml y respuesta-getPVP.xml.
 * Salida esperada:
 *   KSTMSDHC8GB: 10,20 €
 *   3DSNG: 270,00 €
 *   NOEXISTE: [SOAP-ENV:Client] No existe ningún producto con el código NOEXISTE.
 */
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    header('Content-Type: text/plain; charset=UTF-8');
}

$urlWsdl = getenv('URL_WSDL') ?: 'http://127.0.0.1:8000/getPVP.php?wsdl';

try {
    $cliente = new SoapClient($urlWsdl, ['cache_wsdl' => WSDL_CACHE_NONE, 'connection_timeout' => 5, 'trace' => true]);
} catch (SoapFault $fault) {
    error_log('Error SOAP: ' . $fault->getMessage());
    exit("No se puede leer el WSDL ($urlWsdl). ¿Está arrancado el servicio?" . PHP_EOL);
}

foreach (['KSTMSDHC8GB', '3DSNG', 'NOEXISTE'] as $codigo) {
    try {
        $pvp = $cliente->getPVP($codigo);                   // primero la llamada: si falla, no se escribe nada
        echo $codigo, ': ', number_format($pvp, 2, ',', '.'), ' €', PHP_EOL;
    } catch (SoapFault $fault) {
        echo $codigo, ': [', $fault->faultcode, '] ', $fault->getMessage(), PHP_EOL;
    }
}
