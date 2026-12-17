<?php
/*
 * 52-tiempo-real/tiempo-real.php
 *  TIEMPO REAL: SONDEO, SERVER-SENT EVENTS Y WEBSOCKET, con los pedidos y el chat del Bar Baio.
 *  Clases y funciones: Api\WebSocket (aceptacion, respuestaHandshake, codificar, decodificar, conectar,
 *  enviar, recibir), sha1, base64_encode, pack, unpack, stream_socket_server, stream_select,
 *  stream_socket_client, procesoEnSegundoPlano
 *  Ejecutar: php tiempo-real.php (arranca sse/ y websocket/servidor.php en segundo plano). No usa Internet.
 *
 *  HTTP es "pregunta-respuesta": el servidor no puede hablar si el cliente no pregunta. Para avisar de
 *  algo AL MOMENTO (un pedido listo, un mensaje de chat) hay tres caminos:
 *   - sondeo (polling): el cliente pregunta cada pocos segundos (sencillo, pero desperdicia peticiones);
 *   - Server-Sent Events (SSE): una respuesta HTTP que no termina y por la que el servidor va enviando
 *     eventos (solo servidor -> cliente; funciona con PHP normal);
 *   - WebSocket: una conexión que queda abierta y por la que los DOS lados hablan cuando quieren. Necesita
 *     un servidor que mantenga las conexiones: en PHP, un programa propio (websocket/servidor.php)
 *     o librerías como Ratchet, ReactPHP u OpenSwoole.
 *
 *  Cómo trabajar este fichero:
 *   1. Pon un punto de ruptura en la primera línea de código y ejecuta en modo depuración.
 *   2. Avanza con F10; F11 en WebSocket::codificar() y decodificar() para ver los bits de cada trama.
 *   3. Los comentarios a la derecha indican el resultado esperado.
 */
require_once __DIR__ . '/../09-comun-api/utilidades.php';

use Api\WebSocket;

// ---------------------------------------------------------------------------------------------
// Sondeo (polling) — Preguntar cada N segundos "¿hay algo nuevo?"
// ENLACE: https://developer.mozilla.org/es/docs/Web/API/setInterval
// ENUNCIADO EJEMPLO: la pantalla de la sala pregunta cada 5 s si hay pedidos listos durante una hora.
// NOTA: en una hora son 720 peticiones para enterarse de, por ejemplo, 30 pedidos: el 96 % no traen
//       nada. Y un pedido puede esperar hasta 5 s en aparecer. Aun así, para algo poco urgente, es lo
//       más sencillo (y funciona en cualquier hosting).
// ---------------------------------------------------------------------------------------------
titulo('Sondeo');
$segundos = 3600;
$cadaCuanto = 5;
$pedidos = 30;
$peticiones = intdiv($segundos, $cadaCuanto);
ver('peticiones en una hora', $peticiones);                  // 720
ver('peticiones vacías', round(100 * ($peticiones - $pedidos) / $peticiones) . ' %'); // "96 %"
ver('retraso medio de un aviso (s)', $cadaCuanto / 2);       // 2.5

// ---------------------------------------------------------------------------------------------
// Server-Sent Events — El formato: líneas "campo: valor" y una línea en blanco por evento
// ENLACE: https://developer.mozilla.org/es/docs/Web/API/Server-sent_events/Using_server-sent_events
// ENUNCIADO EJEMPLO: sse/eventos.php avisa de los pedidos listos.
// NOTA: Content-Type: text/event-stream. "id" permite reanudar (el navegador reenvía Last-Event-ID),
//       "event" es el tipo (addEventListener('listo', ...)), "data" el contenido y "retry" los ms antes
//       de reconectar. En PHP: echo + flush() para enviar cada evento en cuanto se produce.
// ---------------------------------------------------------------------------------------------
titulo('SSE: formato');
function eventoSse(int $id, string $tipo, array $datos): string
{
    return "id: $id\nevent: $tipo\ndata: " . json_encode($datos, JSON_UNESCAPED_UNICODE) . "\n\n";
}
/** Lo que hace EventSource en el navegador: separar los eventos de un texto SSE. */
function leerSse(string $texto): array
{
    $eventos = [];
    foreach (preg_split("/\n\n/", trim($texto)) as $bloque) {
        $evento = [];
        foreach (explode("\n", $bloque) as $linea) {
            [$campo, $valor] = array_pad(explode(': ', $linea, 2), 2, '');
            $evento[$campo] = $valor;
        }
        if (isset($evento['data'])) {
            $eventos[] = $evento;
        }
    }
    return $eventos;
}
$flujo = "retry: 2000\n\n" . eventoSse(1, 'listo', ['pedido' => 23, 'mesa' => 4]) . eventoSse(2, 'listo', ['pedido' => 24, 'mesa' => 7]);
ver('lo que envía el servidor', $flujo);                               // (ver salida)
ver('lo que entiende el navegador', leerSse($flujo));                  // (ver salida)

// ---------------------------------------------------------------------------------------------
// SSE de verdad — Publicar y reanudar con Last-Event-ID
// ENLACE: https://html.spec.whatwg.org/multipage/server-sent-events.html#the-last-event-id-header
// ENUNCIADO EJEMPLO: la cocina publica dos pedidos; una pantalla que se desconectó tras el primero
//                    se vuelve a conectar.
// NOTA: el servidor solo le manda lo que se perdió (id > Last-Event-ID). Prueba la página en el
//       navegador: php -S 127.0.0.1:8052 en la carpeta sse y abre http://127.0.0.1:8052 en dos ventanas.
// ---------------------------------------------------------------------------------------------
titulo('SSE de verdad');
@unlink(__DIR__ . '/sse/datos/pedidos-listos.json');                  // empezar sin eventos
$sse = servidorLocal(__DIR__ . '/sse', null);
$publicar = function (int $pedido, int $mesa) use ($sse): int {
    $curl = curl_init("$sse/publicar.php");
    curl_setopt_array($curl, [CURLOPT_POST => true, CURLOPT_POSTFIELDS => http_build_query(['pedido' => $pedido, 'mesa' => $mesa]), CURLOPT_RETURNTRANSFER => true]);
    curl_exec($curl);
    return curl_getinfo($curl, CURLINFO_RESPONSE_CODE);
};
ver('publicar pedido 23', $publicar(23, 4));                 // 201
ver('publicar pedido 24', $publicar(24, 7));                 // 201
ver('publicar mesa 99', $publicar(25, 99));                  // 422
$curl = curl_init("$sse/eventos.php");
curl_setopt_array($curl, [CURLOPT_RETURNTRANSFER => true, CURLOPT_HTTPHEADER => ['Accept: text/event-stream', 'Last-Event-ID: 1']]);
$recibido = leerSse(curl_exec($curl));
ver('Content-Type', curl_getinfo($curl, CURLINFO_CONTENT_TYPE)); // "text/event-stream; charset=utf-8"
ver('con Last-Event-ID: 1 llegan', array_column($recibido, 'id')); // ['2']

// ---------------------------------------------------------------------------------------------
// WebSocket: el "handshake" — Un GET con Upgrade y la respuesta 101
// ENLACE: https://developer.mozilla.org/es/docs/Web/API/WebSockets_API/Writing_WebSocket_servers
// ENLACE: https://www.rfc-editor.org/rfc/rfc6455#section-1.3
// ENUNCIADO EJEMPLO: el navegador abre new WebSocket('ws://127.0.0.1:8053/?nombre=Uxía').
// NOTA: Sec-WebSocket-Accept = base64(sha1(clave + GUID fijo)). Demuestra que el servidor entiende
//       WebSocket (no es un servidor HTTP cualquiera que devuelve lo que le llega). El valor del ejemplo
//       es el de la RFC 6455.
// ---------------------------------------------------------------------------------------------
titulo('Handshake');
$peticion = "GET /?nombre=Uxía HTTP/1.1\r\nHost: 127.0.0.1:8053\r\nUpgrade: websocket\r\nConnection: Upgrade\r\n"
    . "Sec-WebSocket-Key: dGhlIHNhbXBsZSBub25jZQ==\r\nSec-WebSocket-Version: 13\r\nOrigin: http://127.0.0.1:8053\r\n\r\n";
ver('aceptación', WebSocket::aceptacion('dGhlIHNhbXBsZSBub25jZQ==')); // "s3pPLMBiTxaQ9kYGzzhZRbK+xOo="
verHttp('respuesta del servidor', WebSocket::respuestaHandshake($peticion));
ver('un GET normal', WebSocket::respuestaHandshake("GET / HTTP/1.1\r\nHost: localhost\r\n\r\n")); // NULL

// ---------------------------------------------------------------------------------------------
// WebSocket: las tramas — FIN + opcode, máscara, longitud y datos
// ENLACE: https://www.rfc-editor.org/rfc/rfc6455#section-5.2
// ENUNCIADO EJEMPLO: el servidor envía "Hola" y el navegador envía "Hello" (ejemplo de la RFC).
// NOTA: 0x81 = FIN (1) + opcode 1 (texto). Del servidor al cliente, sin máscara; del cliente al
//       servidor, SIEMPRE con máscara (4 bytes al azar y XOR): así un proxy antiguo no confunde los datos
//       con una petición HTTP.
// ---------------------------------------------------------------------------------------------
titulo('Tramas');
$delServidor = WebSocket::codificar('Hola');
ver('servidor -> cliente', bin2hex($delServidor));           // "8104486f6c61"
$delCliente = WebSocket::codificar('Hello', WebSocket::TEXTO, "\x37\xfa\x21\x3d");   // máscara de la RFC
ver('cliente -> servidor', bin2hex($delCliente));            // "818537fa213d7f9f4d5158"
$leida = WebSocket::decodificar($delCliente);
ver('decodificada', [$leida['opcode'], $leida['enmascarada'], $leida['datos'], $leida['bytes']]); // [1, true, 'Hello', 11]
ver('trama incompleta', WebSocket::decodificar(substr($delCliente, 0, 5))); // NULL

// ---------------------------------------------------------------------------------------------
// Longitudes y tipos de trama — 7, 16 o 64 bits; texto, cerrar, ping y pong
// ENLACE: https://developer.mozilla.org/es/docs/Web/API/WebSocket/close
// ENUNCIADO EJEMPLO: un mensaje largo (la carta entera) y el cierre ordenado de la conexión.
// NOTA: hasta 125 bytes la longitud cabe en el 2.º byte; 126 = vienen 2 bytes más; 127 = vienen 8.
//       Cerrar (opcode 8) lleva un código de 2 bytes: 1000 = normal, 1001 = se va, 1002 = error de
//       protocolo, 1008 = viola la política. Ping (9) se contesta con un pong (10) con los mismos datos.
// ---------------------------------------------------------------------------------------------
titulo('Longitudes y opcodes');
foreach ([125, 126, 70000] as $longitud) {
    $trama = WebSocket::codificar(str_repeat('x', $longitud));
    echo "$longitud bytes de datos -> cabecera de ", strlen($trama) - $longitud, ' bytes; 2.º byte = ', ord($trama[1]), nl();
}
$cierre = WebSocket::codificar(pack('n', 1000) . 'Fin del servicio', WebSocket::CERRAR);
$cierreLeido = WebSocket::decodificar($cierre);
ver('cerrar: opcode y código', [$cierreLeido['opcode'], unpack('n', $cierreLeido['datos'])[1]]); // [8, 1000]
ver('ping', bin2hex(WebSocket::codificar('ola', WebSocket::PING))); // "89036f6c61"

// ---------------------------------------------------------------------------------------------
// El chat de verdad — websocket/servidor.php con dos clientes
// ENLACE: https://www.php.net/manual/es/function.stream-select.php
// ENUNCIADO EJEMPLO: Uxía (sala) y la cocina hablan por el chat.
// NOTA: el servidor es UN proceso que espera con stream_select() a que pase algo en cualquier
//       conexión y reenvía cada mensaje a todos (broadcast). Para verlo en el navegador:
//       php servidor.php en la carpeta websocket y abre http://127.0.0.1:8053/?nombre=Uxía en dos pestañas.
// ---------------------------------------------------------------------------------------------
titulo('Chat');
$puerto = puertoLibre();
procesoEnSegundoPlano([PHP_BINARY, '-d', 'xdebug.mode=off', 'servidor.php', (string) $puerto], $puerto, __DIR__ . '/websocket');
$sala = WebSocket::conectar("ws://127.0.0.1:$puerto/?nombre=Ux%C3%ADa");
ver('sala recibe', WebSocket::recibir($sala));               // "{"tipo":"sistema","texto":"Uxía entrou"}"
WebSocket::recibir($sala);                                             // la lista de presentes
$cocina = WebSocket::conectar("ws://127.0.0.1:$puerto/?nombre=Cocina");
ver('sala recibe', WebSocket::recibir($sala));               // "{"tipo":"sistema","texto":"Cocina entrou"}"
ver('presentes', json_decode(WebSocket::recibir($sala), true)['nombres']); // ['Uxía', 'Cocina']
WebSocket::enviar($sala, json_encode(['texto' => 'Mesa 4: dúas de polbo']));
$mensaje = json_decode(WebSocket::recibir($cocina), true);
while ($mensaje['tipo'] !== 'mensaje') {                               // la cocina también recibió avisos antes
    $mensaje = json_decode(WebSocket::recibir($cocina), true);
}
ver('cocina recibe', [$mensaje['autor'], $mensaje['texto']]); // ['Uxía', 'Mesa 4: dúas de polbo']
$eco = json_decode(WebSocket::recibir($sala), true);                  // a quien lo envía también le llega
ver('sala recibe su propio mensaje', $eco['texto']);         // "Mesa 4: dúas de polbo"
WebSocket::enviar($cocina, 'ola', WebSocket::PING);
ver('respuesta al ping', bin2hex(fread($cocina, 16)));       // "8a036f6c61"
fclose($cocina);                                                       // la cocina se desconecta
ver('sala recibe', json_decode(WebSocket::recibir($sala), true)['texto']); // "Cocina saíu"

// ---------------------------------------------------------------------------------------------
// Seguridad en WebSocket — Lo que el protocolo NO hace por ti
// ENLACE: https://cheatsheetseries.owasp.org/cheatsheets/WebSocket_Security_Cheat_Sheet.html
// ENUNCIADO EJEMPLO: preparar el chat para usarlo fuera del bar.
// NOTA: el navegador NO aplica CORS a WebSocket: el servidor debe comprobar la cabecera Origin del
//       handshake. Además: wss:// (cifrado), autenticar (token en el primer mensaje o cookie de sesión),
//       limitar tamaño y frecuencia de mensajes, validar el JSON y pintar con textContent.
// ---------------------------------------------------------------------------------------------
titulo('Seguridad');
function origenPermitido(string $peticion, array $permitidos): bool
{
    return preg_match('/^Origin:\s*(\S+)\s*$/im', $peticion, $m) === 1 && in_array($m[1], $permitidos, true);
}
ver('Origin del propio chat', origenPermitido($peticion, ['http://127.0.0.1:8053'])); // true
ver('Origin de otra web', origenPermitido(str_replace('http://127.0.0.1:8053', 'https://malvada.example', $peticion), ['http://127.0.0.1:8053'])); // false

// ---------------------------------------------------------------------------------------------
// Aplicación — ¿Qué técnica para cada caso?
// ENUNCIADO EJEMPLO: tres encargos que llegan a BK Programación.
// NOTA: si solo habla el servidor, SSE (más sencillo, HTTP normal, reconexión automática). Si hablan
//       los dos y hace falta poco retraso, WebSocket. Si los avisos son raros y no corre prisa, sondeo.
// ---------------------------------------------------------------------------------------------
titulo('Aplicación');
function tecnicaTiempoReal(bool $clienteEnviaAMenudo, bool $urgente): string
{
    return match (true) {
        $clienteEnviaAMenudo => 'WebSocket',
        $urgente => 'Server-Sent Events',
        default => 'sondeo (polling)',
    };
}
ver('chat sala-cocina', tecnicaTiempoReal(true, true));      // "WebSocket"
ver('pantalla de pedidos listos', tecnicaTiempoReal(false, true)); // "Server-Sent Events"
ver('aviso de nueva versión de la carta', tecnicaTiempoReal(false, false)); // "sondeo (polling)"
