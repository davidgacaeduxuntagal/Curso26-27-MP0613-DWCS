<?php
/*
 * Api\Peticion
 *  Una petición HTTP como objeto: método, ruta, parámetros de la consulta (?a=1), cabeceras y cuerpo.
 *  Se puede crear "a mano" (para probar la API desde la terminal o el depurador, sin servidor) o con
 *  desdeGlobales() a partir de lo que PHP recibe en un servidor web ($_SERVER, $_GET, php://input).
 *  Es una versión mínima de lo que hacen PSR-7 y los frameworks (Slim, Laravel, Symfony).
 */
declare(strict_types=1);

namespace Api;

final class Peticion
{
    /** @var array<string, string> cabeceras con el nombre en minúsculas (HTTP no distingue mayúsculas) */
    public readonly array $cabeceras;

    /** @var array<string, string> parámetros de la ruta ({id} en /platos/{id}); los rellena el Router */
    public array $parametros = [];

    /** @var array<string, mixed> datos que añaden los "middleware" (por ejemplo, el usuario autenticado) */
    public array $atributos = [];

    /**
     * @param array<string, mixed>  $consulta  parámetros de la URL (?pagina=2&orden=precio)
     * @param array<string, string> $cabeceras nombre => valor
     */
    public function __construct(
        public readonly string $metodo,
        public readonly string $ruta,
        public readonly array $consulta = [],
        array $cabeceras = [],
        public readonly string $cuerpo = '',
    ) {
        $normalizadas = [];
        foreach ($cabeceras as $nombre => $valor) {
            $normalizadas[strtolower($nombre)] = $valor;
        }
        $this->cabeceras = $normalizadas;
    }

    /**
     * Crea la petición a partir de una URL completa: new Peticion('GET', '/platos?pagina=2') sería
     * incorrecto (la ruta no lleva la consulta), Peticion::de('GET', '/platos?pagina=2') la separa.
     */
    public static function de(string $metodo, string $url, array $cabeceras = [], string|array|null $cuerpo = null): self
    {
        $ruta = parse_url($url, PHP_URL_PATH) ?: '/';
        parse_str(parse_url($url, PHP_URL_QUERY) ?? '', $consulta);
        if (is_array($cuerpo)) {                                  // un array se envía como JSON
            $cabeceras['Content-Type'] ??= 'application/json';
            $cuerpo = json_encode($cuerpo, JSON_UNESCAPED_UNICODE);
        }
        return new self(strtoupper($metodo), $ruta, $consulta, $cabeceras, $cuerpo ?? '');
    }

    /**
     * Crea la petición con lo que ha recibido PHP en el servidor web. $base es la parte de la URL donde
     * está instalada la API ('' con "php -S", '/tienda/api' si está en una subcarpeta de Apache).
     */
    public static function desdeGlobales(string $base = ''): self
    {
        $ruta = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
        $ruta = rawurldecode($ruta);
        if ($base !== '' && str_starts_with($ruta, $base)) {
            $ruta = substr($ruta, strlen($base));
        }
        if (str_starts_with($ruta, '/index.php')) {               // /index.php/platos/3 también vale (sin reescritura)
            $ruta = substr($ruta, strlen('/index.php'));
        }
        $cabeceras = [];
        foreach ($_SERVER as $clave => $valor) {                  // HTTP_ACCEPT_LANGUAGE -> accept-language
            if (str_starts_with($clave, 'HTTP_')) {
                $cabeceras[str_replace('_', '-', strtolower(substr($clave, 5)))] = (string) $valor;
            }
        }
        if (isset($_SERVER['CONTENT_TYPE'])) {                    // estas dos no llevan el prefijo HTTP_
            $cabeceras['content-type'] = $_SERVER['CONTENT_TYPE'];
        }
        if (isset($_SERVER['CONTENT_LENGTH'])) {
            $cabeceras['content-length'] = $_SERVER['CONTENT_LENGTH'];
        }
        $cuerpo = (string) file_get_contents('php://input');      // el cuerpo "en bruto" (JSON, XML...)
        return new self($_SERVER['REQUEST_METHOD'] ?? 'GET', $ruta === '' ? '/' : $ruta, $_GET, $cabeceras, $cuerpo);
    }

    /** Valor de una cabecera (sin distinguir mayúsculas) o null si no ha llegado. */
    public function cabecera(string $nombre): ?string
    {
        return $this->cabeceras[strtolower($nombre)] ?? null;
    }

    /** Un parámetro de la consulta como texto (null si no está o no es un texto: ?id[]=1 llega como array). */
    public function consulta(string $nombre): ?string
    {
        $valor = $this->consulta[$nombre] ?? null;
        return is_string($valor) ? $valor : null;
    }

    /**
     * El cuerpo JSON como array asociativo. Lanza ErrorHttp 415 si no se ha enviado como JSON y 400 si el
     * texto no es JSON válido o no es un objeto {...}.
     *
     * @return array<string, mixed>
     */
    public function json(): array
    {
        $tipo = strtolower(trim(explode(';', $this->cabecera('Content-Type') ?? '')[0]));
        // application/json o un tipo "+json" (application/merge-patch+json, application/problem+json...)
        if ($tipo !== 'application/json' && !preg_match('#^application/[a-z0-9.+-]+\+json$#', $tipo)) {
            throw new ErrorHttp(415, 'Tipo de contenido no admitido', 'Envía el cuerpo en JSON con la cabecera Content-Type: application/json');
        }
        try {
            $datos = json_decode($this->cuerpo, true, 32, JSON_THROW_ON_ERROR);
        } catch (\JsonException $e) {
            throw new ErrorHttp(400, 'JSON mal formado', $e->getMessage());
        }
        if (!is_array($datos) || array_is_list($datos) && $datos !== []) {
            throw new ErrorHttp(400, 'JSON mal formado', 'Se esperaba un objeto JSON {...}');
        }
        return $datos;
    }

    /** La petición como el texto que viaja por la red (útil para verla en el depurador o en los ejemplos). */
    public function __toString(): string
    {
        $url = $this->ruta . ($this->consulta === [] ? '' : '?' . http_build_query($this->consulta));
        $texto = "{$this->metodo} $url HTTP/1.1\r\n";
        foreach ($this->cabeceras as $nombre => $valor) {
            $texto .= ucwords($nombre, '-') . ": $valor\r\n";
        }
        return $texto . "\r\n" . $this->cuerpo;
    }
}
