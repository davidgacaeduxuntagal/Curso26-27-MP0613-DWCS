<?php
/*
 * Api\Grpc
 *  gRPC "a mano" para ver qué viaja por la red. Una llamada gRPC es una petición HTTP/2:
 *      POST /paquete.Servicio/Metodo           Content-Type: application/grpc     TE: trailers
 *      cuerpo = una o varias TRAMAS: 1 byte (0 = sin comprimir) + 4 bytes con la longitud + el mensaje
 *               protobuf
 *  y la respuesta trae sus mensajes en tramas iguales y el resultado en los "trailers" (cabeceras que
 *  llegan DESPUÉS del cuerpo): grpc-status (0 = OK) y grpc-message.
 *
 *  gRPC-Web es la variante para navegadores y servidores HTTP/1.1 (como php -S): las mismas tramas, pero
 *  Content-Type application/grpc-web+proto y los trailers van al final del cuerpo en una trama marcada
 *  con el bit 0x80.
 *
 *  En un proyecto real: cliente con la extensión grpc de PECL y el código que genera protoc con el
 *  plugin grpc_php_plugin; servidor con RoadRunner (spiral/roadrunner-grpc) o con OpenSwoole.
 */
declare(strict_types=1);

namespace Api;

use Google\Protobuf\Internal\Message;

final class Grpc
{
    /** Códigos de estado de gRPC (no son los de HTTP: una llamada fallida suele llegar con HTTP 200). */
    public const ESTADOS = [
        0 => 'OK', 1 => 'CANCELLED', 2 => 'UNKNOWN', 3 => 'INVALID_ARGUMENT', 4 => 'DEADLINE_EXCEEDED',
        5 => 'NOT_FOUND', 6 => 'ALREADY_EXISTS', 7 => 'PERMISSION_DENIED', 8 => 'RESOURCE_EXHAUSTED',
        12 => 'UNIMPLEMENTED', 13 => 'INTERNAL', 14 => 'UNAVAILABLE', 16 => 'UNAUTHENTICATED',
    ];

    /** Envuelve un mensaje (ya serializado) en una trama: indicador + longitud (4 bytes, big endian) + datos. */
    public static function trama(string $bytes, int $indicador = 0): string
    {
        return chr($indicador) . pack('N', strlen($bytes)) . $bytes;
    }

    /**
     * Separa un cuerpo en sus tramas.
     *
     * @return list<array{0: int, 1: string}> [indicador, bytes] de cada trama
     */
    public static function tramas(string $cuerpo): array
    {
        $tramas = [];
        $posicion = 0;
        while ($posicion + 5 <= strlen($cuerpo)) {
            $indicador = ord($cuerpo[$posicion]);
            $longitud = unpack('N', substr($cuerpo, $posicion + 1, 4))[1];
            $tramas[] = [$indicador, substr($cuerpo, $posicion + 5, $longitud)];
            $posicion += 5 + $longitud;
        }
        return $tramas;
    }

    /**
     * Llamada gRPC de verdad (HTTP/2 con cURL). $claseRespuesta: clase generada por protoc.
     *
     * @return array{mensajes: list<Message>, estado: int, detalle: string}
     */
    public static function llamar(string $url, Message $peticion, string $claseRespuesta, ?string $certificados = null, int $tiempoMaximo = 10): array
    {
        $trailers = [];
        $curl = curl_init($url);
        curl_setopt_array($curl, [
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => self::trama($peticion->serializeToString()),
            CURLOPT_HTTP_VERSION => str_starts_with($url, 'https') ? CURL_HTTP_VERSION_2TLS : CURL_HTTP_VERSION_2_PRIOR_KNOWLEDGE,
            CURLOPT_HTTPHEADER => ['Content-Type: application/grpc', 'TE: trailers'],
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => $tiempoMaximo,
            CURLOPT_HEADERFUNCTION => function ($curl, string $linea) use (&$trailers): int {
                // cURL entrega por aquí las cabeceras Y los trailers de HTTP/2
                if (preg_match('/^(grpc-[a-z-]+):\s*(.*)$/i', trim($linea), $m)) {
                    $trailers[strtolower($m[1])] = $m[2];
                }
                return strlen($linea);
            },
        ]);
        if ($certificados !== null) {
            curl_setopt($curl, CURLOPT_CAINFO, $certificados);
        }
        $cuerpo = curl_exec($curl);
        if ($cuerpo === false) {
            return ['mensajes' => [], 'estado' => 14, 'detalle' => 'UNAVAILABLE: ' . curl_error($curl)];
        }
        return self::respuesta($cuerpo, $trailers, $claseRespuesta);
    }

    /**
     * Llamada gRPC-Web (HTTP/1.1): la que puede hacer un navegador o PHP contra un servidor normal.
     *
     * @return array{mensajes: list<Message>, estado: int, detalle: string}
     */
    public static function llamarWeb(string $url, Message $peticion, string $claseRespuesta, int $tiempoMaximo = 10): array
    {
        $curl = curl_init($url);
        curl_setopt_array($curl, [
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => self::trama($peticion->serializeToString()),
            CURLOPT_HTTPHEADER => ['Content-Type: application/grpc-web+proto', 'X-Grpc-Web: 1'],
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => $tiempoMaximo,
        ]);
        $cuerpo = curl_exec($curl);
        if ($cuerpo === false) {
            return ['mensajes' => [], 'estado' => 14, 'detalle' => 'UNAVAILABLE: ' . curl_error($curl)];
        }
        $trailers = [];
        foreach (self::tramas($cuerpo) as [$indicador, $bytes]) {
            if ($indicador & 0x80) {                              // la trama de los trailers: "clave: valor\r\n..."
                foreach (explode("\r\n", trim($bytes)) as $linea) {
                    [$clave, $valor] = array_map('trim', explode(':', $linea, 2)) + [1 => ''];
                    $trailers[strtolower($clave)] = $valor;
                }
            }
        }
        return self::respuesta($cuerpo, $trailers, $claseRespuesta);
    }

    /**
     * Lado SERVIDOR de gRPC-Web: atiende POST /paquete.Servicio/Metodo llamando al método del objeto
     * $servicio con el mismo nombre. El método recibe el mensaje de petición (su clase se deduce del tipo
     * del parámetro) y devuelve un mensaje o, si es "stream", un generador de mensajes.
     *
     * @return array{0: array<string, string>, 1: string} [cabeceras, cuerpo] (siempre HTTP 200)
     */
    public static function atenderWeb(object $servicio, string $ruta, string $cuerpo): array
    {
        $cabeceras = ['Content-Type' => 'application/grpc-web+proto'];
        $salida = '';
        $estado = 0;
        $detalle = '';
        try {
            $metodo = basename($ruta);                                // /baio.carta.v1.Carta/ObtenerPlato -> ObtenerPlato
            if (!preg_match('/^[A-Z]\w*$/', $metodo) || !method_exists($servicio, $metodo)) {
                throw new ErrorGrpc(12, "Método desconocido: $metodo");
            }
            $tipo = (new \ReflectionMethod($servicio, $metodo))->getParameters()[0]->getType()->getName();
            $tramas = self::tramas($cuerpo);
            if (count($tramas) !== 1) {
                throw new ErrorGrpc(3, 'Se esperaba exactamente un mensaje');
            }
            $peticion = new $tipo();
            $peticion->mergeFromString($tramas[0][1]);
            $resultado = $servicio->$metodo($peticion);
            foreach ($resultado instanceof \Generator ? $resultado : [$resultado] as $mensaje) {
                $salida .= self::trama($mensaje->serializeToString());
            }
        } catch (ErrorGrpc $error) {
            $estado = $error->codigo;
            $detalle = $error->getMessage();
        } catch (\Exception $error) {                                 // mensaje protobuf mal formado, etc.
            $estado = 13;
            $detalle = 'Error interno';
        }
        $trailers = "grpc-status: $estado\r\ngrpc-message: " . rawurlencode($detalle) . "\r\n";
        return [$cabeceras, $salida . self::trama($trailers, 0x80)];
    }

    /** Convierte el cuerpo y los trailers en mensajes, estado y detalle. */
    private static function respuesta(string $cuerpo, array $trailers, string $claseRespuesta): array
    {
        $mensajes = [];
        foreach (self::tramas($cuerpo) as [$indicador, $bytes]) {
            if ($indicador & 0x80) {
                continue;
            }
            $mensaje = new $claseRespuesta();
            $mensaje->mergeFromString($bytes);
            $mensajes[] = $mensaje;
        }
        return [
            'mensajes' => $mensajes,
            'estado' => (int) ($trailers['grpc-status'] ?? 2),
            'detalle' => rawurldecode($trailers['grpc-message'] ?? ''),
        ];
    }
}
