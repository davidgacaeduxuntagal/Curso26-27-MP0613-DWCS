<?php
/*
 * clienteSoap/consumir.php — Cliente del servicio SOAP sin WSDL de servidorSoap/servidor.php.
 *
 * Sin WSDL, el cliente no sabe nada del servicio: hay que darle la dirección (location) y el espacio de nombres
 * (uri), y saber qué operaciones hay y qué parámetros reciben (porque conocemos el código del servidor).
 *
 * Cómo probarlo (el servidor tiene que estar arrancado: php -S 127.0.0.1:8000 en servidorSoap):
 *   - en otra terminal:   php consumir.php
 *   - o en el navegador, con OTRO servidor:   php -S 127.0.0.1:8001 (en clienteSoap) y http://127.0.0.1:8001/consumir.php
 * ¡Cuidado! El servidor integrado de PHP atiende las peticiones de UNA EN UNA: si la página del cliente y el servicio
 * están en el mismo "php -S", la página espera al servicio y el servicio espera a que acabe la página: se bloquea.
 * Por eso van en dos puertos. Con Apache no pasa (atiende varias peticiones a la vez).
 * La variable de entorno URL_SERVICIO permite cambiar la dirección del servicio sin tocar el código.
 * Usamos 127.0.0.1 y no "localhost": en Windows, localhost se intenta primero por IPv6 (::1) y, como el servidor
 * escucha solo en 127.0.0.1 (IPv4), cada llamada tardaría unos 2 segundos más.
 *
 * Salida esperada:
 *   Resultado de saludo: ¡Hola Manolo!
 *   Resultado de suma: 80
 *   Resultado de resta: 22
 *   ...
 *   Error del servicio en suma [SOAP-ENV:Client]: Los operandos deben ser números.
 */
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    header('Content-Type: text/plain; charset=UTF-8');
}

$url = getenv('URL_SERVICIO') ?: 'http://127.0.0.1:8000/servidor.php';

try {
    $cliente = new SoapClient(null, [
        'location' => $url,                 // dónde está el servicio
        'uri' => 'urn:operaciones',         // su espacio de nombres (el mismo que en el servidor)
        'trace' => true,                    // para ver los mensajes con __getLastRequest() / __getLastResponse()
        'connection_timeout' => 5,
    ]);

    // Dos formas de llamar a una operación: __soapCall('nombre', [parámetros]) o como un método del objeto
    $saludo = $cliente->__soapCall('saludo', ['Manolo']);
    $suma = $cliente->__soapCall('suma', [51, 29]);
    $resta = $cliente->resta(51, 29);

    echo 'Resultado de saludo: ', $saludo, PHP_EOL;
    echo 'Resultado de suma: ', $suma, PHP_EOL;
    echo 'Resultado de resta: ', $resta, PHP_EOL;

    // ¡Las claves del array de __soapCall NO se usan! Los parámetros van por POSICIÓN: esto calcula 29 - 51
    echo "Con ['b' => 29, 'a' => 51]: ", $cliente->__soapCall('resta', ['b' => 29, 'a' => 51]), PHP_EOL;

    echo PHP_EOL, 'Petición SOAP de la última llamada (fíjate en param0 y param1):', PHP_EOL, $cliente->__getLastRequest(), PHP_EOL;
} catch (SoapFault $fault) {
    error_log('Error SOAP: ' . $fault->getMessage());
    exit("No se puede usar el servicio en $url. ¿Está arrancado?" . PHP_EOL);
}

// Los errores que manda el servidor (SoapFault 'Client') llegan como excepciones SoapFault
foreach ([['saludo', ['   ']], ['suma', [5, 'tres']]] as [$operacion, $parametros]) {
    try {
        $cliente->__soapCall($operacion, $parametros);
    } catch (SoapFault $fault) {
        echo "Error del servicio en $operacion [", $fault->faultcode, ']: ', $fault->getMessage(), PHP_EOL;
    }
}
