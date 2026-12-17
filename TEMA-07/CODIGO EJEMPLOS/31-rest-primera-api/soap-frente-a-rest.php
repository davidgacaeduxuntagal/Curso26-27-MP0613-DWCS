<?php
/*
 * 31-rest-primera-api/soap-frente-a-rest.php
 *  SOAP FRENTE A REST: la misma pregunta ("¿cuál es el PVP del producto 1?") tal como viaja por la red con
 *  el servicio SOAP de la tienda (20-servicio-tienda) y con su API REST. Los mensajes se construyen como texto para compararlos
 *  (no hace falta ningún servidor ni la red).
 *  Ejecutar: php soap-frente-a-rest.php
 */
require_once __DIR__ . '/../09-comun-api/utilidades.php';

// ---------------------------------------------------------------------------------------------
// La petición — SOAP: un POST con un sobre XML; REST: un GET a la URL del recurso
// ENLACE: https://www.w3.org/TR/soap12-part0/
// ENUNCIADO EJEMPLO: la web de una tienda asociada pregunta el precio del producto 1.
// NOTA: en SOAP la OPERACIÓN (getPvp) va dentro del XML y todas las llamadas van a la misma URL con POST
//       (por eso no se pueden guardar en caché). En REST la URL identifica el RECURSO y el método dice qué
//       se hace con él. (El espacio de nombres urn:tienda es un ejemplo: cada servicio tiene el suyo.)
// ---------------------------------------------------------------------------------------------
titulo('La petición');
$sobre = <<<'XML'
    <?xml version="1.0" encoding="UTF-8"?>
    <soap:Envelope xmlns:soap="http://schemas.xmlsoap.org/soap/envelope/" xmlns:t="urn:tienda">
      <soap:Body>
        <t:getPvp><codP>1</codP></t:getPvp>
      </soap:Body>
    </soap:Envelope>
    XML;
$peticionSoap = "POST /servidorSoap/servicio.php HTTP/1.1\r\nContent-Type: text/xml; charset=utf-8\r\n"
    . "SOAPAction: \"urn:tienda#getPvp\"\r\nContent-Length: " . strlen($sobre) . "\r\n\r\n" . $sobre;
$peticionRest = "GET /api/productos/1 HTTP/1.1\r\nAccept: application/json\r\n\r\n";
verHttp('SOAP', $peticionSoap);
verHttp('REST', $peticionRest);
ver('bytes SOAP / REST', [strlen($peticionSoap), strlen($peticionRest)]); // (ver salida)

// ---------------------------------------------------------------------------------------------
// La respuesta — Un sobre XML con el resultado frente a un JSON con el recurso
// ENLACE: https://www.json.org/json-es.html
// ENUNCIADO EJEMPLO: el servidor contesta con el precio.
// NOTA: SOAP devuelve exactamente lo que dice el WSDL (un float); REST devuelve la representación del
//       producto (el pvp y los demás campos) y el cliente toma lo que necesita.
// ---------------------------------------------------------------------------------------------
titulo('La respuesta');
$respuestaSoap = <<<'XML'
    <?xml version="1.0" encoding="UTF-8"?>
    <soap:Envelope xmlns:soap="http://schemas.xmlsoap.org/soap/envelope/" xmlns:t="urn:tienda">
      <soap:Body>
        <t:getPvpResponse><return>270</return></t:getPvpResponse>
      </soap:Body>
    </soap:Envelope>
    XML;
$respuestaRest = json_encode(['id' => 1, 'nombre' => 'Nintendo 3DS negro', 'nombre_corto' => '3DSNG', 'pvp' => 270.0, 'familia' => 'CONSOL'],
                             JSON_UNESCAPED_UNICODE | JSON_PRESERVE_ZERO_FRACTION);
ver('PVP leído del XML', (float) simplexml_load_string($respuestaSoap)->children('soap', true)->Body->children('t', true)->getPvpResponse->children()->return); // 270.0
ver('PVP leído del JSON', json_decode($respuestaRest, true)['pvp']); // 270.0

// ---------------------------------------------------------------------------------------------
// Los errores — SoapFault frente a códigos de estado HTTP
// ENLACE: https://developer.mozilla.org/es/docs/Web/HTTP/Status
// ENUNCIADO EJEMPLO: se pregunta por el producto 999, que no existe.
// NOTA: un servicio SOAP responde un <soap:Fault> (casi siempre con un 500); una API REST, un código que
//       dice qué ha pasado (404) y, en el cuerpo, el detalle en formato Problem Details.
// ---------------------------------------------------------------------------------------------
titulo('Los errores');
$tabla = [
    'producto que no existe' => ['SOAP' => '500 + soap:Fault', 'REST' => '404 Not Found'],
    'parámetro mal escrito' => ['SOAP' => '500 + soap:Fault', 'REST' => '400 Bad Request'],
    'operación que no existe' => ['SOAP' => '500 + soap:Fault', 'REST' => '404 o 405 (+ Allow)'],
];
foreach ($tabla as $caso => $respuestas) {
    echo rellenar($caso, 26), rellenar('SOAP: ' . $respuestas['SOAP'], 26), 'REST: ', $respuestas['REST'], nl();
}

// ---------------------------------------------------------------------------------------------
// Aplicación — Las cuatro operaciones del servicio en los dos estilos
// ENUNCIADO EJEMPLO: la chuleta que BK Programación entrega a quien usaba el servicio SOAP.
// NOTA: el cliente SOAP llama a métodos ($cliente->getPvp(1)) gracias al WSDL; el cliente REST hace
//       peticiones HTTP (cliente.php) y la documentación es el documento OpenAPI (32-api-tienda).
// ---------------------------------------------------------------------------------------------
titulo('Aplicación');
$operaciones = [
    '$cliente->getFamilias()' => 'GET /api/familias',
    "\$cliente->getProductosFamilia('CONSOL')" => 'GET /api/familias/CONSOL/productos',
    '$cliente->getPvp(1)' => 'GET /api/productos/1  -> ["pvp"]',
    '$cliente->getStock(1, 1)' => 'GET /api/productos/1/stock/1  -> ["unidades"]',
];
foreach ($operaciones as $soap => $rest) {
    echo rellenar($soap, 42), $rest, nl();
}
