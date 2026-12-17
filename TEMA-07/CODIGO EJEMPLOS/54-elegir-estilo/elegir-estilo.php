<?php
/*
 * 54-elegir-estilo/elegir-estilo.php
 *  ELEGIR EL ESTILO DE API: la misma pregunta ("nombre y precio del plato 9") en SOAP, REST, GraphQL y gRPC,
 *  lo que viaja en cada caso y una "chuleta" para decidir qué estilo usar.
 *  Clases y funciones: Baio\ApiCarta, Baio\EsquemaGraphQL, Baio\ServicioCarta, GraphQL\GraphQL,
 *  Message::serializeToString (todas en 09-comun-api)
 *  Ejecutar: php elegir-estilo.php. No usa la red.
 *
 *  Cómo trabajar este fichero:
 *   1. Pon un punto de ruptura en la primera línea de código y ejecuta en modo depuración.
 *   2. Avanza con F10 y compara los tamaños.
 *   3. Los comentarios a la derecha indican el resultado esperado.
 */
require_once __DIR__ . '/../09-comun-api/utilidades.php';

use Baio\ApiCarta;
use Baio\BaseDatos;
use Baio\EsquemaGraphQL;
use Baio\RepositorioPlatos;
use Baio\ServicioCarta;
use GraphQL\GraphQL;

// ---------------------------------------------------------------------------------------------
// La misma pregunta en cuatro estilos — "nombre y precio del plato 9"
// ENLACE: https://blog.bytebytego.com/p/api-architectural-styles (comparativa de estilos)
// ENUNCIADO EJEMPLO: María compara lo que viaja con SOAP, REST, GraphQL y gRPC.
// NOTA: SOAP envuelve la operación y el resultado en XML (el sobre pesa más que los datos); REST devuelve
//       el recurso entero (con enlaces); GraphQL, justo lo pedido (pero la consulta también viaja); gRPC,
//       bytes sin nombres de campo.
// ---------------------------------------------------------------------------------------------
titulo('Cuatro estilos');
$repositorio = new RepositorioPlatos(BaseDatos::abrir());
$rest = pedir(new ApiCarta($repositorio, 'clave'), 'GET', '/platos/9');
$consulta = '{ plato(id: 9) { nombre precio } }';
$graphql = json_encode(GraphQL::executeQuery(EsquemaGraphQL::crear($repositorio), $consulta)->toArray(), JSON_UNESCAPED_UNICODE);
$grpc = (new ServicioCarta($repositorio))->ObtenerPlato(new Baio\Grpc\PedirPlato(['id' => 9]));
$soloLoPedido = new Baio\Grpc\Plato(['nombre' => $grpc->getNombre(), 'precio' => $grpc->getPrecio()]);
$sobre = fn(string $cuerpo) => '<?xml version="1.0" encoding="UTF-8"?><soap:Envelope xmlns:soap="http://schemas.xmlsoap.org/soap/envelope/"'
    . ' xmlns:b="urn:baio"><soap:Body>' . $cuerpo . '</soap:Body></soap:Envelope>';
$soapPeticion = $sobre('<b:getPlato><id>9</id></b:getPlato>');
$soapRespuesta = $sobre('<b:getPlatoResponse><nombre>Merluza á galega</nombre><precio>16</precio></b:getPlatoResponse>');
ver('SOAP: bytes de petición + respuesta', strlen($soapPeticion) + strlen($soapRespuesta)); // 461
ver('REST: bytes de la respuesta', strlen($rest->cuerpo));   // 254
ver('GraphQL: bytes de consulta + respuesta', strlen($consulta) + strlen($graphql)); // 95
ver('gRPC: bytes del mensaje entero / solo lo pedido', [strlen($grpc->serializeToString()), strlen($soloLoPedido->serializeToString())]); // [49, 28]

// ---------------------------------------------------------------------------------------------
// Aplicación — Recomendar un estilo de API según las necesidades
// ENUNCIADO EJEMPLO: la "chuleta" de BK Programación para empezar un proyecto.
// NOTA: no hay un estilo mejor: REST es la opción por defecto (simple, cacheable, la entiende todo el
//       mundo); los demás resuelven problemas concretos. SOAP sigue vivo en la administración, la banca y
//       los sistemas heredados: se usa cuando el otro lado lo ofrece así. Muchas empresas combinan varios:
//       REST hacia fuera, gRPC entre sus microservicios, WebSocket para el chat y webhooks para avisar a
//       terceros.
// ---------------------------------------------------------------------------------------------
titulo('Aplicación');
function recomendarEstilo(array $n): string
{
    return match (true) {
        $n['otroSistemaNosAvisa'] ?? false => 'Webhook (POST firmado a nuestra URL)',
        $n['soloOfreceWsdl'] ?? false => 'SOAP (el otro sistema publica un WSDL: SoapClient)',
        $n['bidireccionalTiempoReal'] ?? false => 'WebSocket',
        $n['avisosDelServidor'] ?? false => 'Server-Sent Events',
        ($n['entreMicroservicios'] ?? false) && ($n['altoRendimiento'] ?? false) => 'gRPC',
        ($n['clientesMuyDistintos'] ?? false) && ($n['datosMuyRelacionados'] ?? false) => 'GraphQL',
        default => 'REST',
    };
}
$casos = [
    'API pública de la carta para otras webs' => [],
    'Chat entre sala y cocina' => ['bidireccionalTiempoReal' => true],
    'Pantalla de pedidos listos' => ['avisosDelServidor' => true],
    'Cocina <-> almacén <-> facturación (100 000 llamadas/día)' => ['entreMicroservicios' => true, 'altoRendimiento' => true],
    'App, web y reloj con pantallas muy distintas' => ['clientesMuyDistintos' => true, 'datosMuyRelacionados' => true],
    'La pasarela de pago nos avisa de cada cobro' => ['otroSistemaNosAvisa' => true],
    'El servicio de la Seguridad Social que solo da un WSDL' => ['soloOfreceWsdl' => true],
    'El catálogo de la tienda para webs asociadas' => [],
];
foreach ($casos as $caso => $necesidades) {
    echo rellenar($caso, 62), recomendarEstilo($necesidades), nl();   // rellenar(): str_pad cuenta bytes (á = 2)
}
