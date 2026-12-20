<?php
/*
 * TAREA-07 BÁSICA: La carta del Bar Baio por SOAP
 *  - funciones.php: funciones auxiliares del servicio y del cliente. No escribe nada en la página.
 */
declare(strict_types=1);

// función auxiliar e(string $texto): string -> escapar el texto para escribirlo en HTML
function e(string $texto): string
{
    return htmlspecialchars($texto, ENT_QUOTES, 'UTF-8');
}

// función auxiliar formatoEuros(float $importe): string -> 14.5 => "14,50 €"
function formatoEuros(float $importe): string
{
    return number_format($importe, 2, ',', '.') . ' €';
}

// función crearServidor(): SoapServer -> servidor SOAP con el WSDL, el classmap y la clase CartaBaio
function crearServidor(): SoapServer
{
    $servidor = new SoapServer(RUTA_WSDL, [
        'classmap' => ['Plato' => Plato::class],          // tipo del WSDL => clase de PHP
        'cache_wsdl' => WSDL_CACHE_NONE,                   // mientras se escribe el WSDL: que no use una copia vieja
    ]);
    // los argumentos que siguen al nombre de la clase se pasan a su constructor
    $servidor->setClass(CartaBaio::class, RUTA_CARTA);
    return $servidor;
}

// función crearCliente(): SoapClient -> cliente con el WSDL y el mismo classmap (ClienteSoapLocal si SOAP_LOCAL=1)
function crearCliente(): SoapClient
{
    $opciones = [
        'classmap' => ['Plato' => Plato::class],           // los <plato> llegan como objetos Plato, no stdClass
        'features' => SOAP_SINGLE_ELEMENT_ARRAYS,          // una lista de UN elemento llega también como array
        'cache_wsdl' => WSDL_CACHE_NONE,
        'trace' => true,                                    // guarda los mensajes: __getLastRequest()...
        'exceptions' => true,                               // los Fault llegan como excepciones SoapFault
        'connection_timeout' => 5,
    ];
    if (getenv('SOAP_LOCAL') === '1') {
        // Pruebas con un solo "php -S": el servidor SOAP se crea en este mismo proceso (ver ClienteSoapLocal.php)
        require_once __DIR__ . '/ClienteSoapLocal.php';
        require_once __DIR__ . '/CartaBaio.php';
        return new ClienteSoapLocal(crearServidor(), RUTA_WSDL, $opciones);
    }
    return new SoapClient(URL_WSDL, $opciones);
}

// función auxiliar textoDeLaUrl(string $nombre): string -> el parámetro GET sin espacios a los lados ('' si falta o no es texto)
function textoDeLaUrl(string $nombre): string
{
    $valor = $_GET[$nombre] ?? '';
    return is_string($valor) ? trim($valor) : '';        // ?categoria[]=x llega como array: no vale
}

// función auxiliar xmlBonito(string $xml): string -> el XML con sangría para leer los mensajes SOAP
function xmlBonito(string $xml): string
{
    if (trim($xml) === '') {
        return '';                                          // loadXML('') lanza un ValueError
    }
    $documento = new DOMDocument();
    $documento->preserveWhiteSpace = false;
    $documento->formatOutput = true;
    libxml_use_internal_errors(true);                       // si no es XML, sin avisos de PHP
    $esXml = $documento->loadXML($xml);
    libxml_clear_errors();
    return $esXml ? rtrim((string) $documento->saveXML($documento->documentElement)) : $xml;
}

// función mensajeDeError(SoapFault $fault): string -> el texto del Fault si es culpa de la petición; si no, uno genérico
function mensajeDeError(SoapFault $fault): string
{
    // "SOAP-ENV:Client" (con prefijo: viene del servicio): qué está mal en la petición, pensado para el usuario.
    // Cualquier otro ("SOAP-ENV:Server", o los que crea el propio SoapClient sin prefijo: "HTTP" si no conecta,
    // "WSDL" si no puede leer el WSDL, "Client" si la respuesta no es XML...): sin detalles técnicos.
    if (str_ends_with((string) $fault->faultcode, ':Client')) {
        return $fault->getMessage();
    }
    return 'Ahora mismo no se puede consultar la carta. Inténtalo más tarde.';
}
