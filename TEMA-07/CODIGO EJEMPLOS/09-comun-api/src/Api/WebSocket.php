<?php
/*
 * Api\WebSocket
 *  El protocolo WebSocket (RFC 6455) escrito a mano, para ver cómo funciona:
 *   1. "Handshake": el cliente hace un GET normal con Upgrade: websocket y Sec-WebSocket-Key; el
 *      servidor contesta 101 Switching Protocols con Sec-WebSocket-Accept = base64(sha1(clave + GUID)).
 *   2. Desde ahí la conexión TCP queda abierta y los dos lados se mandan TRAMAS cuando quieren:
 *        byte 1: FIN (¿última parte?) + opcode (1 texto, 2 binario, 8 cerrar, 9 ping, 10 pong)
 *        byte 2: MASK (¿enmascarada?) + longitud (0-125; 126 = 2 bytes más; 127 = 8 bytes más)
 *        [4 bytes de máscara si MASK]  + datos (si hay máscara, cada byte XOR con la máscara)
 *      Las tramas del CLIENTE al servidor van SIEMPRE enmascaradas; las del servidor, nunca.
 *  En un proyecto real: Ratchet o ReactPHP/Socket, OpenSwoole, Workerman... o un servicio aparte
 *  (Mercure, Soketi, Pusher) al que PHP solo le pasa los mensajes.
 */
declare(strict_types=1);

namespace Api;

final class WebSocket
{
    public const GUID = '258EAFA5-E914-47DA-95CA-C5AB0DC85B11';     // fijo, lo dice la RFC 6455
    public const TEXTO = 1;
    public const BINARIO = 2;
    public const CERRAR = 8;
    public const PING = 9;
    public const PONG = 10;

    /** @var array<int, string> bytes recibidos que aún no forman una trama completa (por conexión) */
    private static array $pendiente = [];

    /** Valor de Sec-WebSocket-Accept para una Sec-WebSocket-Key. */
    public static function aceptacion(string $clave): string
    {
        return base64_encode(sha1(trim($clave) . self::GUID, true));
    }

    /** Respuesta 101 del servidor a la petición de "upgrade" (o null si la petición no es WebSocket). */
    public static function respuestaHandshake(string $peticion): ?string
    {
        if (!preg_match('/^Upgrade:\s*websocket\s*$/im', $peticion) || !preg_match('/^Sec-WebSocket-Key:\s*(\S+)\s*$/im', $peticion, $m)) {
            return null;
        }
        return "HTTP/1.1 101 Switching Protocols\r\n"
            . "Upgrade: websocket\r\n"
            . "Connection: Upgrade\r\n"
            . 'Sec-WebSocket-Accept: ' . self::aceptacion($m[1]) . "\r\n\r\n";
    }

    /**
     * Codifica una trama. $mascara: 4 bytes (las tramas del cliente) o null (las del servidor).
     */
    public static function codificar(string $datos, int $opcode = self::TEXTO, ?string $mascara = null): string
    {
        $longitud = strlen($datos);
        $trama = chr(0x80 | $opcode);                                // FIN = 1: el mensaje va entero
        $bitMascara = $mascara === null ? 0 : 0x80;
        if ($longitud <= 125) {
            $trama .= chr($bitMascara | $longitud);
        } elseif ($longitud <= 0xFFFF) {
            $trama .= chr($bitMascara | 126) . pack('n', $longitud);   // 2 bytes, big endian
        } else {
            $trama .= chr($bitMascara | 127) . pack('J', $longitud);   // 8 bytes, big endian
        }
        if ($mascara !== null) {
            $trama .= $mascara . self::enmascarar($datos, $mascara);
        } else {
            $trama .= $datos;
        }
        return $trama;
    }

    /**
     * Decodifica la PRIMERA trama de $buffer. Devuelve null si aún no ha llegado entera.
     *
     * @return array{fin: bool, opcode: int, enmascarada: bool, datos: string, bytes: int}|null
     */
    public static function decodificar(string $buffer): ?array
    {
        if (strlen($buffer) < 2) {
            return null;
        }
        $byte1 = ord($buffer[0]);
        $byte2 = ord($buffer[1]);
        $enmascarada = ($byte2 & 0x80) !== 0;
        $longitud = $byte2 & 0x7F;
        $posicion = 2;
        if ($longitud === 126) {
            if (strlen($buffer) < 4) {
                return null;
            }
            $longitud = unpack('n', substr($buffer, 2, 2))[1];
            $posicion = 4;
        } elseif ($longitud === 127) {
            if (strlen($buffer) < 10) {
                return null;
            }
            $longitud = unpack('J', substr($buffer, 2, 8))[1];
            $posicion = 10;
        }
        $mascara = '';
        if ($enmascarada) {
            $mascara = substr($buffer, $posicion, 4);
            $posicion += 4;
        }
        if (strlen($buffer) < $posicion + $longitud) {
            return null;                                             // falta parte de la trama: esperar
        }
        $datos = substr($buffer, $posicion, $longitud);
        return [
            'fin' => ($byte1 & 0x80) !== 0,
            'opcode' => $byte1 & 0x0F,
            'enmascarada' => $enmascarada,
            'datos' => $enmascarada ? self::enmascarar($datos, $mascara) : $datos,
            'bytes' => $posicion + $longitud,
        ];
    }

    /** XOR de cada byte con la máscara (la misma operación enmascara y desenmascara). */
    public static function enmascarar(string $datos, string $mascara): string
    {
        $resultado = '';
        for ($i = 0, $n = strlen($datos); $i < $n; $i++) {
            $resultado .= $datos[$i] ^ $mascara[$i % 4];
        }
        return $resultado;
    }

    // ---- cliente (para probar un servidor desde PHP) ------------------------------------------------

    /**
     * Abre una conexión WebSocket (ws://host:puerto/ruta) y hace el handshake. Devuelve el socket.
     *
     * @throws \RuntimeException si no se puede conectar o el servidor no acepta
     */
    public static function conectar(string $url, float $tiempoMaximo = 5.0)
    {
        $partes = parse_url($url);
        $host = $partes['host'] ?? 'localhost';
        $puerto = $partes['port'] ?? 80;
        $ruta = ($partes['path'] ?? '/') . (isset($partes['query']) ? '?' . $partes['query'] : '');
        $socket = @stream_socket_client("tcp://$host:$puerto", $codigo, $mensaje, $tiempoMaximo);
        if ($socket === false) {
            throw new \RuntimeException("No se puede conectar con $host:$puerto ($mensaje)");
        }
        stream_set_timeout($socket, (int) ceil($tiempoMaximo));
        $clave = base64_encode(random_bytes(16));
        fwrite($socket, "GET $ruta HTTP/1.1\r\nHost: $host:$puerto\r\nUpgrade: websocket\r\nConnection: Upgrade\r\n"
            . "Sec-WebSocket-Key: $clave\r\nSec-WebSocket-Version: 13\r\n\r\n");
        $respuesta = '';
        while (!str_contains($respuesta, "\r\n\r\n") && !feof($socket)) {
            $respuesta .= (string) fread($socket, 1024);
        }
        $esperada = self::aceptacion($clave);
        if (!str_starts_with($respuesta, 'HTTP/1.1 101') || !str_contains($respuesta, $esperada)) {
            throw new \RuntimeException('El servidor no ha aceptado la conexión WebSocket');
        }
        return $socket;
    }

    /** Envía un texto desde el cliente (enmascarado, como exige el protocolo). */
    public static function enviar($socket, string $texto, int $opcode = self::TEXTO): void
    {
        fwrite($socket, self::codificar($texto, $opcode, random_bytes(4)));
    }

    /** Espera y devuelve el siguiente mensaje de texto del servidor (null si se cierra o se agota el tiempo). */
    public static function recibir($socket): ?string
    {
        $id = get_resource_id($socket);
        $buffer = self::$pendiente[$id] ?? '';                       // lo que sobró de una lectura anterior
        while (true) {
            $trama = self::decodificar($buffer);
            if ($trama !== null) {
                self::$pendiente[$id] = substr($buffer, $trama['bytes']);
                return $trama['opcode'] === self::CERRAR ? null : $trama['datos'];
            }
            $trozo = fread($socket, 8192);
            if ($trozo === false || $trozo === '' && (feof($socket) || stream_get_meta_data($socket)['timed_out'])) {
                return null;
            }
            $buffer .= $trozo;
        }
    }
}
