<?php
/*
 * 51-grpc/grpc.php
 *  gRPC Y PROTOCOL BUFFERS: el contrato .proto, las clases generadas, el formato binario por dentro, la
 *  evolución del contrato, JSON de protobuf, las tramas gRPC, llamadas gRPC-Web a un servidor PHP y una
 *  llamada gRPC real (HTTP/2) a un servicio público, con la carta del Bar Baio.
 *  Clases y funciones: clases generadas por protoc (Baio\Grpc\Plato, PedirPlato, FiltroPlatos,
 *  ListaPlatos), Message::serializeToString, mergeFromString, serializeToJsonString,
 *  mergeFromJsonString, Api\Grpc (trama, tramas, llamar, llamarWeb), pack, unpack, bin2hex, chr, ord
 *  Ejecutar: php grpc.php. El bloque "gRPC real" necesita Internet (si no hay, lo dice y sigue).
 *
 *  gRPC (Google, 2016; hoy de la CNCF) es una forma de llamar a funciones de OTRO programa como si
 *  fueran locales (RPC). El contrato se escribe en un fichero .proto (09-comun-api/proto/carta.proto) y protoc genera
 *  las clases de los mensajes en cualquier lenguaje. Los mensajes viajan en Protocol Buffers: un formato
 *  BINARIO, compacto y con tipos, mucho más pequeño que JSON. Va sobre HTTP/2 y se usa sobre todo entre
 *  microservicios. En PHP: las clases (google/protobuf, Composer) funcionan en cualquier XAMPP; el
 *  cliente "oficial" necesita la extensión grpc de PECL y el servidor, RoadRunner u OpenSwoole. Aquí se
 *  hace todo con cURL para ver qué viaja por la red.
 *
 *  Cómo trabajar este fichero:
 *   1. Pon un punto de ruptura en la primera línea de código y ejecuta en modo depuración.
 *   2. Avanza con F10; abre 09-comun-api/proto/carta.proto al lado. F11 en Api\Grpc para ver las tramas.
 *   3. Los comentarios a la derecha indican el resultado esperado. El bloque de grpcb.in necesita
 *      Internet (si no hay, lo dice y sigue).
 */
require_once __DIR__ . '/../09-comun-api/utilidades.php';

use Api\Grpc;
use Baio\Grpc\FiltroPlatos;
use Baio\Grpc\ListaPlatos;
use Baio\Grpc\PedirPlato;
use Baio\Grpc\Plato;
use Externo\Hello\HelloRequest;
use Externo\Hello\HelloResponse;

// ---------------------------------------------------------------------------------------------
// El contrato .proto — Mensajes con campos NUMERADOS y un servicio con métodos
// ENLACE: https://protobuf.dev/programming-guides/proto3/
// ENUNCIADO EJEMPLO: el servicio Carta que la cocina, la sala y la web usan para hablar entre sí.
// NOTA: el número de cada campo (nombre = 2) es lo que viaja, no el nombre. protoc genera una clase PHP
//       por mensaje (src/Baio/Grpc): protoc --proto_path=proto --php_out=src proto/carta.proto
// ---------------------------------------------------------------------------------------------
titulo('El contrato');
$proto = file_get_contents(__DIR__ . '/../09-comun-api/proto/carta.proto');
preg_match_all('/^message (\w+)/m', $proto, $mensajes);
preg_match_all('/^\s*rpc (\w+) \((\w+)\) returns \((stream )?(\w+)\)/m', $proto, $rpcs, PREG_SET_ORDER);
ver('mensajes', $mensajes[1]);                               // ['Plato', 'PedirPlato', 'FiltroPlatos', 'ListaPlatos']
ver('métodos', array_map(fn($r) => "{$r[1]}({$r[2]}) -> {$r[3]}{$r[4]}", $rpcs)); // (ver salida)

// ---------------------------------------------------------------------------------------------
// Las clases generadas — Objetos con getters y setters TIPADOS
// ENLACE: https://protobuf.dev/reference/php/php-generated/
// ENUNCIADO EJEMPLO: la cocina construye el mensaje del pulpo.
// NOTA: el constructor acepta un array con los nombres del .proto; un campo que no existe o un valor
//       del tipo equivocado lanza una excepción (en JSON pasaría sin avisar).
// ---------------------------------------------------------------------------------------------
titulo('Mensajes');
$pulpo = new Plato(['id' => 1, 'nombre' => 'Pulpo á feira', 'categoria' => 'raciones', 'precio' => 14.5, 'alergenos' => ['moluscos']]);
ver('getNombre()', $pulpo->getNombre());                     // "Pulpo á feira"
ver('getVegetariano() (no se dio)', $pulpo->getVegetariano()); // false
ver('alergenos (RepeatedField)', iterator_to_array($pulpo->getAlergenos())); // ['moluscos']
verError('setPrecio("barato")', fn() => $pulpo->setPrecio('barato')); // "Exception: Expect float."
verError('campo inexistente', fn() => new Plato(['foto' => 'pulpo.jpg'])); // "UnexpectedValueException: Invalid message property: foto"

// ---------------------------------------------------------------------------------------------
// Serializar — Del objeto a bytes (y vuelta)
// ENLACE: https://protobuf.dev/programming-guides/encoding/
// ENUNCIADO EJEMPLO: comparar el tamaño del pulpo en protobuf y en JSON.
// NOTA: los bytes no se leen a simple vista (bin2hex los enseña en hexadecimal). Para leerlos hace falta
//       la clase generada desde el MISMO .proto: el mensaje no dice qué es cada campo, solo su número.
// ---------------------------------------------------------------------------------------------
titulo('Serializar');
$bytes = $pulpo->serializeToString();
ver('bytes en hexadecimal', bin2hex($bytes));                // "0801120e50756c706f20c3a12066656972611a08726163696f6e6573210000000000002d4032086d6f6c7573636f73"
$json = json_encode(['id' => 1, 'nombre' => 'Pulpo á feira', 'categoria' => 'raciones', 'precio' => 14.5, 'vegetariano' => false, 'alergenos' => ['moluscos']], JSON_UNESCAPED_UNICODE);
ver('tamaño protobuf / JSON', [strlen($bytes), strlen($json)]); // [47, 116]
$leido = new Plato();
$leido->mergeFromString($bytes);
ver('leído de los bytes', $leido->getNombre());              // "Pulpo á feira"

// ---------------------------------------------------------------------------------------------
// El formato por dentro — Etiqueta (número << 3 | tipo) + valor
// ENLACE: https://protobuf.dev/programming-guides/encoding/#structure
// ENUNCIADO EJEMPLO: descifrar a mano los primeros bytes del pulpo.
// NOTA: tipo 0 = "varint" (enteros y bool en 7 bits por byte: los pequeños ocupan 1 byte); tipo 1 =
//       64 bits (double); tipo 2 = longitud + bytes (string, listas, mensajes). Un campo con su valor
//       por defecto (0, "", false) NO se envía: por eso vegetariano=false no aparece.
// ---------------------------------------------------------------------------------------------
titulo('Formato por dentro');
/** Codifica un entero no negativo como varint. */
function varint(int $numero): string
{
    $bytes = '';
    do {
        $siete = $numero & 0x7F;                                       // los 7 bits más bajos
        $numero >>= 7;
        $bytes .= chr($numero > 0 ? $siete | 0x80 : $siete);           // bit alto = "siguen más bytes"
    } while ($numero > 0);
    return $bytes;
}
/** Lista de campos [número, tipo, valor] de un mensaje (solo los tipos 0, 1 y 2). */
function campos(string $bytes): array
{
    $resultado = [];
    $i = 0;
    $leerVarint = function () use ($bytes, &$i): int {
        $valor = 0;
        $desplazamiento = 0;
        do {
            $byte = ord($bytes[$i++]);
            $valor |= ($byte & 0x7F) << $desplazamiento;
            $desplazamiento += 7;
        } while ($byte & 0x80);
        return $valor;
    };
    while ($i < strlen($bytes)) {
        $etiqueta = $leerVarint();
        $numero = $etiqueta >> 3;
        $tipo = $etiqueta & 7;
        $valor = match ($tipo) {
            0 => $leerVarint(),
            1 => unpack('e', substr($bytes, ($i += 8) - 8, 8))[1],    // double, little endian
            2 => substr($bytes, ($i += ($longitud = $leerVarint())) - $longitud, $longitud),
        };
        $resultado[] = [$numero, $tipo, $valor];
    }
    return $resultado;
}
ver('varint(1) / varint(300)', [bin2hex(varint(1)), bin2hex(varint(300))]); // ['01', 'ac02']
ver('PedirPlato{id: 300}', bin2hex((new PedirPlato(['id' => 300]))->serializeToString())); // "08ac02"
ver('campos del pulpo', campos($bytes));                               // (ver salida)

// ---------------------------------------------------------------------------------------------
// Evolucionar el contrato — Compatibilidad hacia atrás y hacia delante
// ENLACE: https://protobuf.dev/programming-guides/dos-donts/
// ENUNCIADO EJEMPLO: la versión nueva de la cocina añade el campo 7 (foto); la sala aún usa la vieja.
// NOTA: un programa antiguo IGNORA los campos que no conoce (y hasta los conserva al reenviar). Reglas:
//       añadir campos con números nuevos, no cambiar ni reutilizar números, no cambiar tipos.
// ---------------------------------------------------------------------------------------------
titulo('Evolución');
$deLaVersionNueva = (new PedirPlato(['id' => 5]))->serializeToString() . chr((7 << 3) | 2) . chr(3) . 'abc';
$viejo = new PedirPlato();
$viejo->mergeFromString($deLaVersionNueva);
ver('el programa viejo lee el id', $viejo->getId());         // 5
ver('y conserva el campo 7 al reenviar', bin2hex($viejo->serializeToString())); // "08053a03616263"

// ---------------------------------------------------------------------------------------------
// JSON de protobuf — serializeToJsonString y mergeFromJsonString
// ENLACE: https://protobuf.dev/programming-guides/json/
// ENUNCIADO EJEMPLO: depurar un mensaje o pasárselo a una web que solo entiende JSON.
// NOTA: los nombres pasan a lowerCamelCase (solo_vegetarianos -> soloVegetarianos) y los valores por
//       defecto se omiten. Un campo desconocido es un error salvo que se pida ignorarlo.
// ---------------------------------------------------------------------------------------------
titulo('JSON');
$filtro = new FiltroPlatos(['solo_vegetarianos' => true, 'precio_max' => 6]);
ver('a JSON', $filtro->serializeToJsonString());             // "{"soloVegetarianos":true,"precioMax":6}"
ver('pulpo a JSON (sin vegetariano)', $pulpo->serializeToJsonString()); // "{"id":1,"nombre":"Pulpo á feira","categoria":"raciones","precio":14.5,"alergenos":["moluscos"]}"
$desdeJson = new FiltroPlatos();
$desdeJson->mergeFromJsonString('{"categoria": "postres", "comentario": "para el menú"}', true);   // true = ignorar desconocidos
ver('desde JSON', $desdeJson->getCategoria());               // "postres"

// ---------------------------------------------------------------------------------------------
// Las tramas de gRPC — 1 byte de compresión + 4 bytes de longitud + el mensaje
// ENLACE: https://github.com/grpc/grpc/blob/master/doc/PROTOCOL-HTTP2.md
// ENUNCIADO EJEMPLO: el cuerpo de la petición ObtenerPlato(id: 3).
// NOTA: una respuesta "stream" son varias tramas seguidas en el mismo cuerpo. En gRPC-Web, los
//       trailers (grpc-status) van al final en una trama con el bit 0x80.
// ---------------------------------------------------------------------------------------------
titulo('Tramas');
$trama = Grpc::trama((new PedirPlato(['id' => 3]))->serializeToString());
ver('trama', bin2hex($trama));                               // "00000000020803"
$dos = Grpc::trama('ab') . Grpc::trama("grpc-status: 0\r\n", 0x80);
ver('separar', Grpc::tramas($dos));                                    // (ver salida)

// ---------------------------------------------------------------------------------------------
// Llamar al servicio — gRPC-Web contra nuestro servidor PHP (web/index.php)
// ENLACE: https://github.com/grpc/grpc/blob/master/doc/PROTOCOL-WEB.md
// ENUNCIADO EJEMPLO: la sala pregunta a la cocina por un plato, por los postres y "en directo" por las
//                    carnes.
// NOTA: POST /baio.carta.v1.Carta/ObtenerPlato. El resultado no va en el código HTTP (siempre 200):
//       va en grpc-status (0 OK, 5 NOT_FOUND, 3 INVALID_ARGUMENT...).
// ---------------------------------------------------------------------------------------------
titulo('gRPC-Web');
$servidor = servidorLocal(__DIR__ . '/web', 'index.php');
$carta = "$servidor/baio.carta.v1.Carta";
$uno = Grpc::llamarWeb("$carta/ObtenerPlato", new PedirPlato(['id' => 3]), Plato::class);
ver('ObtenerPlato(3)', [$uno['estado'], $uno['mensajes'][0]->getNombre()]); // [0, 'Croquetas de lacón']
$ninguno = Grpc::llamarWeb("$carta/ObtenerPlato", new PedirPlato(['id' => 99]), Plato::class);
ver('ObtenerPlato(99)', [$ninguno['estado'], Grpc::ESTADOS[$ninguno['estado']], $ninguno['detalle']]); // [5, 'NOT_FOUND', 'No existe el plato 99']
$cero = Grpc::llamarWeb("$carta/ObtenerPlato", new PedirPlato(), Plato::class);
ver('ObtenerPlato() sin id', [$cero['estado'], Grpc::ESTADOS[$cero['estado']]]); // [3, 'INVALID_ARGUMENT']
$postres = Grpc::llamarWeb("$carta/ListarPlatos", new FiltroPlatos(['categoria' => 'postres']), ListaPlatos::class);
$nombres = [];
foreach ($postres['mensajes'][0]->getPlatos() as $plato) {
    $nombres[] = $plato->getNombre();
}
ver('ListarPlatos(postres)', $nombres);                      // ['Tarta de Santiago', 'Filloas', 'Queixo con marmelo']
$carnes = Grpc::llamarWeb("$carta/SeguirPlatos", new FiltroPlatos(['categoria' => 'carnes']), Plato::class);
ver('SeguirPlatos(carnes): mensajes', count($carnes['mensajes'])); // 3
$noExiste = Grpc::llamarWeb("$carta/BorrarPlato", new PedirPlato(['id' => 1]), Plato::class);
ver('método que no existe', Grpc::ESTADOS[$noExiste['estado']]); // "UNIMPLEMENTED"

// ---------------------------------------------------------------------------------------------
// gRPC de verdad (HTTP/2) — Un servicio público de pruebas: grpcb.in
// ENLACE: https://grpcb.in/
// ENLACE: https://www.php.net/manual/es/curl.constants.php (CURL_HTTP_VERSION_2TLS)
// ENUNCIADO EJEMPLO: comprobar que nuestro cliente "a mano" habla con un servidor gRPC real.
// NOTA: necesita Internet y un cURL con HTTP/2 (el de XAMPP 8.2 lo tiene). Los trailers grpc-status
//       llegan DESPUÉS del cuerpo (por eso la petición lleva "TE: trailers"). El certificado HTTPS se
//       comprueba con la lista de autoridades de curl.cainfo (php.ini); si tu equipo no la tiene, pasa como
//       cuarto argumento la ruta de un cacert.pem actualizado (https://curl.se/docs/caextract.html).
// ---------------------------------------------------------------------------------------------
titulo('gRPC real');
$saludo = Grpc::llamar('https://grpcb.in/hello.HelloService/SayHello', new HelloRequest(['greeting' => 'Bar Baio']),
                       HelloResponse::class, null, 10);
if ($saludo['estado'] === 0) {
    ver('SayHello', $saludo['mensajes'][0]->getReply());               // "hello Bar Baio" (necesita Internet)
    $varios = Grpc::llamar('https://grpcb.in/hello.HelloService/LotsOfReplies', new HelloRequest(['greeting' => 'Baio']),
                           HelloResponse::class, null, 10);
    ver('LotsOfReplies: mensajes', count($varios['mensajes']));        // 10 (necesita Internet)
} else {
    ver('sin conexión con grpcb.in', $saludo['detalle']);
}

// ---------------------------------------------------------------------------------------------
// Aplicación — ¿Cuánto ocupa la carta entera en cada formato?
// ENUNCIADO EJEMPLO: decidir el formato para la comunicación entre la cocina y las 20 tablets de sala.
// NOTA: protobuf ocupa bastante menos y no hay que "adivinar" tipos al leer. A cambio no se lee a
//       simple vista ni se prueba desde el navegador escribiendo la URL.
// ---------------------------------------------------------------------------------------------
titulo('Aplicación');
$todos = Grpc::llamarWeb("$carta/ListarPlatos", new FiltroPlatos(), ListaPlatos::class)['mensajes'][0];
$enProtobuf = strlen($todos->serializeToString());
$enJson = strlen($todos->serializeToJsonString());
ver('platos', count($todos->getPlatos()));                   // 13
ver('bytes protobuf / JSON', [$enProtobuf, $enJson]);        // [673, 1326]
ver('protobuf ocupa', round($enProtobuf * 100 / $enJson) . ' % del JSON'); // "51 % del JSON"
