<?php
/*
 * Prestamos\Http\Peticion: la petición que llega a la API (método, ruta, parámetros de la consulta, cabeceras y
 * cuerpo), leída UNA vez de $_SERVER, $_GET y php://input. Los controladores trabajan con este objeto y no con
 * las variables globales.
 */
declare(strict_types=1);

namespace Prestamos\Http;

// final class Peticion: método, ruta, consulta, cabeceras (en minúsculas), cuerpo y parámetros de la ruta
final class Peticion
{
    /** @var array<string, string> parámetros de la ruta que saca el enrutador: /api/v1/portatiles/3 → ['id' => '3'] */
    public array $parametros = [];

    // public ?array $usuario -> el usuario del token (id, usuario, nombre, rol) o null en las rutas públicas
    public ?array $usuario = null;

    /**
     * @param array<string, mixed>  $consulta  $_GET (¡los valores pueden ser arrays: ?page[]=1!)
     * @param array<string, string> $cabeceras con el nombre en minúsculas
     */
    public function __construct(
        public readonly string $metodo,
        public readonly string $ruta,
        public readonly array $consulta = [],
        public readonly array $cabeceras = [],
        public readonly string $cuerpo = '',
    ) {
    }

    // public static function desdeGlobales(): self -> la petición actual a partir de $_SERVER, $_GET y php://input
    public static function desdeGlobales(): self
    {
        $ruta = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
        $ruta = is_string($ruta) ? rtrim($ruta, '/') : '';         // /api/v1/portatiles/ = /api/v1/portatiles
        // En Apache, si la API está en una subcarpeta (SCRIPT_NAME = /prestamos/public/index.php), se quita esa
        // parte de la ruta. (Con php -S y un script enrutador, SCRIPT_NAME es la propia ruta pedida: no se toca.)
        $script = str_replace('\\', '/', (string) ($_SERVER['SCRIPT_NAME'] ?? ''));
        $base = str_ends_with($script, '/index.php') ? substr($script, 0, -strlen('/index.php')) : '';
        if ($base !== '' && ($ruta === $base || str_starts_with($ruta, $base . '/'))) {
            $ruta = substr($ruta, strlen($base));
        }

        $cabeceras = [];
        foreach ($_SERVER as $clave => $valor) {
            if (str_starts_with($clave, 'HTTP_') && is_string($valor)) {   // HTTP_IF_NONE_MATCH → if-none-match
                $cabeceras[strtolower(str_replace('_', '-', substr($clave, 5)))] = $valor;
            }
        }
        // Content-Type llega sin el prefijo HTTP_; Authorization, con Apache, a veces como REDIRECT_HTTP_AUTHORIZATION
        if (isset($_SERVER['CONTENT_TYPE'])) {
            $cabeceras['content-type'] = (string) $_SERVER['CONTENT_TYPE'];
        }
        if (!isset($cabeceras['authorization']) && isset($_SERVER['REDIRECT_HTTP_AUTHORIZATION'])) {
            $cabeceras['authorization'] = (string) $_SERVER['REDIRECT_HTTP_AUTHORIZATION'];
        }

        return new self(
            strtoupper((string) ($_SERVER['REQUEST_METHOD'] ?? 'GET')),
            $ruta === '' ? '/' : $ruta,
            $_GET,
            $cabeceras,
            (string) file_get_contents('php://input'),
        );
    }

    // public function cabecera(string $nombre): ?string -> el valor de una cabecera (sin distinguir mayúsculas) o null
    public function cabecera(string $nombre): ?string
    {
        return $this->cabeceras[strtolower($nombre)] ?? null;
    }

    // public function json(): array -> el cuerpo como array: 415 si no se envía como JSON; 400 si el JSON está mal formado o no es un objeto
    public function json(): array
    {
        $tipo = strtolower(trim(explode(';', $this->cabecera('Content-Type') ?? '')[0]));
        if ($tipo !== 'application/json' && $tipo !== 'application/merge-patch+json') {
            throw new ErrorHttp(415, 'Tipo de contenido no admitido',
                'Envía el cuerpo en JSON con la cabecera Content-Type: application/json.');
        }
        try {
            $datos = json_decode($this->cuerpo, true, 16, JSON_THROW_ON_ERROR);
        } catch (\JsonException $e) {
            throw new ErrorHttp(400, 'JSON mal formado', 'El cuerpo no es un JSON válido (' . $e->getMessage() . ').');
        }
        // {} y [] se decodifican los dos como []: por eso se mira también el primer carácter
        if (!is_array($datos) || !str_starts_with(ltrim($this->cuerpo), '{')) {
            throw new ErrorHttp(400, 'JSON mal formado', 'El cuerpo debe ser un objeto JSON: {"campo": valor, ...}.');
        }
        return $datos;
    }

    // public function etagCoincide(string $cabecera, string $etag): bool -> si If-None-Match o If-Match contiene ese ETag (o *)
    public function etagCoincide(string $cabecera, string $etag): bool
    {
        foreach (explode(',', $this->cabecera($cabecera) ?? '') as $valor) {
            $valor = trim($valor);
            if ($valor === '*' || $valor === $etag) {
                return true;
            }
        }
        return false;
    }
}
