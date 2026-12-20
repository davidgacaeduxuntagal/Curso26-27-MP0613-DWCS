<?php
/*
 * Api\ClienteRest
 *  Cliente de APIs REST con cURL, con todo lo que se espera de un cliente "serio":
 *   - JSON de ida y vuelta (Content-Type y Accept), token Bearer, tiempo máximo;
 *   - los errores de la API (4xx/5xx) y los de red se convierten en una excepción ErrorApi con el
 *     problema que explica el servidor;
 *   - reintentos con espera creciente ("backoff") en 429/503 y fallos de red, SOLO en los métodos
 *     idempotentes (GET, PUT, DELETE...): repetir un POST podría crear dos pedidos;
 *   - respeta Retry-After;
 *   - caché por ETag: repite los GET con If-None-Match y, si recibe 304, usa la copia guardada;
 *   - recorre todas las páginas de una colección siguiendo el enlace rel="next" de la cabecera Link.
 *  Las respuestas son objetos Api\Respuesta (los mismos que usa el servidor).
 */
declare(strict_types=1);

namespace Api;

final class ClienteRest
{
    private const IDEMPOTENTES = ['GET', 'HEAD', 'PUT', 'DELETE', 'OPTIONS'];

    /** @var list<string> una línea por petición enviada (para ver qué ha pasado al depurar) */
    public array $registro = [];

    /** @var array<string, Respuesta> respuestas GET guardadas por URL (con su ETag) */
    private array $cache = [];

    private ?string $token = null;

    public function __construct(
        private readonly string $base,
        private readonly int $reintentos = 2,
        private readonly float $esperaInicial = 0.2,
        private readonly int $tiempoMaximo = 10,
    ) {
    }

    public function usarToken(?string $token): void
    {
        $this->token = $token;
    }

    public function get(string $ruta, array $consulta = []): Respuesta
    {
        return $this->enviar('GET', $ruta . ($consulta === [] ? '' : '?' . http_build_query($consulta)));
    }

    public function post(string $ruta, array $datos): Respuesta
    {
        return $this->enviar('POST', $ruta, $datos);
    }

    public function put(string $ruta, array $datos, array $cabeceras = []): Respuesta
    {
        return $this->enviar('PUT', $ruta, $datos, $cabeceras);
    }

    public function patch(string $ruta, array $cambios, array $cabeceras = []): Respuesta
    {
        return $this->enviar('PATCH', $ruta, $cambios, ['Content-Type' => 'application/merge-patch+json'] + $cabeceras);
    }

    public function delete(string $ruta): Respuesta
    {
        return $this->enviar('DELETE', $ruta);
    }

    /**
     * Todos los elementos de una colección paginada: pide la primera página y sigue el enlace "next"
     * de la cabecera Link hasta que no hay más. Es un generador: pide cada página cuando hace falta.
     */
    public function todos(string $ruta, array $consulta = []): \Generator
    {
        $url = $ruta . ($consulta === [] ? '' : '?' . http_build_query($consulta));
        while ($url !== null) {
            $respuesta = $this->enviar('GET', $url);
            yield from $respuesta->datos()['datos'];
            $siguiente = self::enlaces($respuesta->cabecera('Link') ?? '')['next'] ?? null;
            $url = $siguiente === null ? null : $this->absoluta($siguiente);
        }
    }

    /** Los enlaces que da el servidor ("/v1/platos?pagina=2") son relativos a su raíz, no a $base. */
    private function absoluta(string $enlace): string
    {
        if (str_starts_with($enlace, 'http')) {
            return $enlace;
        }
        $partes = parse_url($this->base);
        $origen = $partes['scheme'] . '://' . $partes['host'] . (isset($partes['port']) ? ':' . $partes['port'] : '');
        return $origen . $enlace;
    }

    /** Cabecera Link -> ['next' => '/v1/platos?pagina=2', 'last' => ...] */
    public static function enlaces(string $link): array
    {
        preg_match_all('/<([^>]*)>\s*;\s*rel="([^"]+)"/', $link, $partes, PREG_SET_ORDER);
        $enlaces = [];
        foreach ($partes as [, $url, $rel]) {
            $enlaces[$rel] = $url;
        }
        return $enlaces;
    }

    /** Envía la petición con reintentos y caché. Lanza ErrorApi si el resultado final es un error. */
    public function enviar(string $metodo, string $ruta, ?array $datos = null, array $cabeceras = []): Respuesta
    {
        $url = str_starts_with($ruta, 'http') ? $ruta : $this->base . $ruta;
        $guardada = $metodo === 'GET' ? ($this->cache[$url] ?? null) : null;
        if ($guardada !== null && $guardada->cabecera('ETag') !== null) {
            $cabeceras['If-None-Match'] = $guardada->cabecera('ETag');
        }

        $intento = 0;
        while (true) {
            $respuesta = $this->unaVez($metodo, $url, $datos, $cabeceras);
            $reintentable = $respuesta->estado === 0 || $respuesta->estado === 429 || $respuesta->estado === 503;
            if (!$reintentable || $intento >= $this->reintentos || !in_array($metodo, self::IDEMPOTENTES, true)) {
                break;
            }
            // Espera: lo que diga Retry-After (como mucho 5 s) o 0,2 s, 0,4 s, 0,8 s... (backoff exponencial)
            $segundos = min(5.0, (float) ($respuesta->cabecera('Retry-After') ?? $this->esperaInicial * 2 ** $intento));
            usleep((int) ($segundos * 1_000_000));
            $intento++;
        }

        if ($respuesta->estado === 304 && $guardada !== null) {
            return $guardada;                                  // no ha cambiado: la copia que ya teníamos
        }
        if ($respuesta->estado === 0) {
            throw new ErrorApi(0, 'No se puede conectar con la API: ' . $respuesta->cuerpo);
        }
        if ($respuesta->estado >= 400) {
            $problema = json_decode($respuesta->cuerpo, true);
            $problema = is_array($problema) ? $problema : [];
            $mensaje = $problema['detail'] ?? $problema['title'] ?? "Error HTTP {$respuesta->estado}";
            throw new ErrorApi($respuesta->estado, $mensaje, $problema, $respuesta);
        }
        if ($metodo === 'GET' && $respuesta->cabecera('ETag') !== null) {
            $this->cache[$url] = $respuesta;
        }
        return $respuesta;
    }

    /** Una petición con cURL. Estado 0 = no hubo respuesta (el cuerpo lleva el error de cURL). */
    private function unaVez(string $metodo, string $url, ?array $datos, array $cabeceras): Respuesta
    {
        $cabeceras += ['Accept' => 'application/json'];
        if ($this->token !== null) {
            $cabeceras['Authorization'] = 'Bearer ' . $this->token;
        }
        if ($datos !== null) {
            $cabeceras += ['Content-Type' => 'application/json'];
        }
        $lineas = [];
        foreach ($cabeceras as $nombre => $valor) {
            $lineas[] = "$nombre: $valor";
        }

        $recibidas = [];
        $curl = curl_init($url);
        curl_setopt_array($curl, [
            CURLOPT_CUSTOMREQUEST => $metodo,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => $lineas,
            CURLOPT_TIMEOUT => $this->tiempoMaximo,
            CURLOPT_NOBODY => $metodo === 'HEAD',
            CURLOPT_HEADERFUNCTION => function ($curl, string $linea) use (&$recibidas): int {
                $partes = explode(':', $linea, 2);
                if (count($partes) === 2) {
                    $recibidas[trim($partes[0])] = trim($partes[1]);
                }
                return strlen($linea);
            },
        ]);
        if ($datos !== null) {
            curl_setopt($curl, CURLOPT_POSTFIELDS, json_encode($datos, JSON_UNESCAPED_UNICODE));
        }
        $cuerpo = curl_exec($curl);
        $estado = curl_getinfo($curl, CURLINFO_RESPONSE_CODE);
        $error = curl_error($curl);
        $this->registro[] = "$metodo " . parse_url($url, PHP_URL_PATH) . (parse_url($url, PHP_URL_QUERY) ? '?' . parse_url($url, PHP_URL_QUERY) : '')
            . ' -> ' . ($cuerpo === false ? "error de red ($error)" : $estado);
        if ($cuerpo === false) {
            return new Respuesta(0, [], $error);
        }
        return new Respuesta($estado, $recibidas, $cuerpo);
    }
}
