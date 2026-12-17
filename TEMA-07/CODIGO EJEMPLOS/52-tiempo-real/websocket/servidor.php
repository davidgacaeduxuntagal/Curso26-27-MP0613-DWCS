<?php
/*
 * 52-tiempo-real/websocket/servidor.php
 *  Servidor WebSocket en PHP "puro" (sin librerías): el chat entre la sala y la cocina del Bar Baio.
 *  NO es una página para Apache ni para php -S: es un programa que se queda funcionando y mantiene
 *  abiertas las conexiones de todos los clientes.
 *
 *  Arrancar (desde esta carpeta):     php servidor.php            (puerto 8053; otro: php servidor.php 9000)
 *  Abrir en el navegador:             http://127.0.0.1:8053/?nombre=Uxía   (varias pestañas = varias personas)
 *  Parar:                             Ctrl+C
 *
 *  Cómo funciona:
 *   - stream_socket_server() abre el puerto y stream_select() espera a que pase algo en CUALQUIERA de los
 *     sockets (una conexión nueva o datos de un cliente): un único proceso atiende a todos.
 *   - Si la primera petición de un cliente es un GET normal, se le envía index.html y se cierra.
 *   - Si es una petición de "upgrade" a WebSocket, se contesta 101 y la conexión queda abierta; cada
 *     mensaje que llega se reenvía a todos (broadcast).
 *  Para algo serio: Ratchet (cboden/ratchet), ReactPHP, OpenSwoole o Workerman, que añaden SSL (wss://),
 *  reconexión, salas, límites... o un servicio aparte como Mercure o Soketi.
 */
declare(strict_types=1);

require_once __DIR__ . '/../../09-comun-api/utilidades.php';

use Api\WebSocket;

const MAXIMO_CLIENTES = 50;
const MAXIMO_BUFFER = 65536;                                  // nadie puede mandarnos más de 64 KB sin procesar

$puerto = (int) ($argv[1] ?? 8053);
$servidor = stream_socket_server("tcp://127.0.0.1:$puerto", $codigo, $mensaje);
if ($servidor === false) {
    fwrite(STDERR, "No se puede abrir el puerto $puerto: $mensaje\n");
    exit(1);
}
echo "Chat del Bar Baio en http://127.0.0.1:$puerto/?nombre=TuNombre (Ctrl+C para parar)\n";

/** @var array<int, array{socket: resource, buffer: string, websocket: bool, nombre: string}> $clientes */
$clientes = [];
$contador = 0;

/** Envía un mensaje JSON a todos los clientes que ya son WebSocket. */
$difundir = function (array $mensaje) use (&$clientes): void {
    $trama = WebSocket::codificar(json_encode($mensaje, JSON_UNESCAPED_UNICODE));
    foreach ($clientes as $cliente) {
        if ($cliente['websocket']) {
            @fwrite($cliente['socket'], $trama);
        }
    }
};

$presentes = function () use (&$clientes, $difundir): void {
    $nombres = array_values(array_map(fn($c) => $c['nombre'], array_filter($clientes, fn($c) => $c['websocket'])));
    $difundir(['tipo' => 'presentes', 'nombres' => $nombres]);
};

$desconectar = function (int $id) use (&$clientes, $difundir, $presentes): void {
    $cliente = $clientes[$id];
    @fclose($cliente['socket']);
    unset($clientes[$id]);
    if ($cliente['websocket']) {
        echo "- {$cliente['nombre']}\n";
        $difundir(['tipo' => 'sistema', 'texto' => "{$cliente['nombre']} saíu"]);
        $presentes();
    }
};

while (true) {
    $lectura = [$servidor];
    foreach ($clientes as $cliente) {
        $lectura[] = $cliente['socket'];
    }
    $escritura = null;
    $excepciones = null;
    if (stream_select($lectura, $escritura, $excepciones, null) === false) {
        break;
    }

    foreach ($lectura as $socket) {
        // 1) Una conexión nueva
        if ($socket === $servidor) {
            $nuevo = @stream_socket_accept($servidor, 0);
            if ($nuevo === false) {
                continue;
            }
            if (count($clientes) >= MAXIMO_CLIENTES) {
                fclose($nuevo);
                continue;
            }
            $clientes[get_resource_id($nuevo)] = ['socket' => $nuevo, 'buffer' => '', 'websocket' => false, 'nombre' => ''];
            continue;
        }

        // 2) Datos de un cliente (o se ha desconectado)
        $id = get_resource_id($socket);
        $datos = @fread($socket, 8192);
        if ($datos === false || $datos === '') {
            $desconectar($id);
            continue;
        }
        $clientes[$id]['buffer'] .= $datos;
        if (strlen($clientes[$id]['buffer']) > MAXIMO_BUFFER) {
            $desconectar($id);
            continue;
        }

        // 2a) Todavía no es WebSocket: esperar la petición HTTP completa
        if (!$clientes[$id]['websocket']) {
            $peticion = $clientes[$id]['buffer'];
            if (!str_contains($peticion, "\r\n\r\n")) {
                continue;
            }
            $respuesta = WebSocket::respuestaHandshake($peticion);
            if ($respuesta === null) {                        // un GET normal: la página del chat
                $html = (string) file_get_contents(__DIR__ . '/index.html');
                fwrite($socket, "HTTP/1.1 200 OK\r\nContent-Type: text/html; charset=utf-8\r\nContent-Length: " . strlen($html)
                    . "\r\nConnection: close\r\n\r\n" . $html);
                $desconectar($id);
                continue;
            }
            fwrite($socket, $respuesta);
            preg_match('#^GET\s+\S*[?&]nombre=([^&\s]*)#', $peticion, $m);
            $nombre = trim(strip_tags(rawurldecode($m[1] ?? '')));
            $nombre = preg_match('/^[\p{L}\p{N} ]{2,20}$/u', $nombre) ? $nombre : 'Anónimo-' . (++$contador);
            $clientes[$id] = ['socket' => $socket, 'buffer' => '', 'websocket' => true, 'nombre' => $nombre];
            echo "+ $nombre\n";
            $difundir(['tipo' => 'sistema', 'texto' => "$nombre entrou"]);
            $presentes();
            continue;
        }

        // 2b) Ya es WebSocket: procesar todas las tramas completas que haya en el buffer
        while (($trama = WebSocket::decodificar($clientes[$id]['buffer'])) !== null) {
            $clientes[$id]['buffer'] = substr($clientes[$id]['buffer'], $trama['bytes']);
            if (!$trama['enmascarada']) {                     // el protocolo exige máscara al cliente
                fwrite($socket, WebSocket::codificar(pack('n', 1002) . 'Falta la máscara', WebSocket::CERRAR));
                $desconectar($id);
                continue 2;
            }
            switch ($trama['opcode']) {
                case WebSocket::TEXTO:
                    $recibido = json_decode($trama['datos'], true);
                    $texto = is_array($recibido) && is_string($recibido['texto'] ?? null) ? trim($recibido['texto']) : '';
                    if ($texto !== '' && mb_strlen($texto) <= 500) {
                        // Se reenvía tal cual: es el NAVEGADOR el que lo pinta como texto (textContent), nunca como HTML
                        $difundir(['tipo' => 'mensaje', 'autor' => $clientes[$id]['nombre'], 'texto' => $texto, 'hora' => date('H:i')]);
                    }
                    break;
                case WebSocket::PING:
                    fwrite($socket, WebSocket::codificar($trama['datos'], WebSocket::PONG));
                    break;
                case WebSocket::CERRAR:
                    fwrite($socket, WebSocket::codificar($trama['datos'], WebSocket::CERRAR));
                    $desconectar($id);
                    continue 3;
            }
        }
    }
}
