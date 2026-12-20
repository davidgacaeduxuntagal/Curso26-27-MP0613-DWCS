<?php
/*
 * src/http.php — Funciones de HTTP de la API: leer la petición y escribir la respuesta
 */
declare(strict_types=1);

// class ErrorApi extends Exception: código HTTP, título, detalle, errores de cada parámetro y cabeceras extra
/** Un error que el controlador frontal convierte en una respuesta application/problem+json (RFC 9457). */
class ErrorApi extends Exception
{
    public function __construct(
        public readonly int $estado,
        public readonly string $titulo,
        public readonly string $detalle = '',
        public readonly array $errores = [],
        public readonly array $cabeceras = [],
    ) {
        parent::__construct($titulo);
    }
}

// función responder(int $estado, ?array $datos, array $cabeceras): código, cabeceras y cuerpo JSON
function responder(int $estado, ?array $datos, array $cabeceras = []): void
{
    http_response_code($estado);
    // CORS: los datos son abiertos, así que cualquier web puede leerlos con fetch (no hay cookies ni claves)
    header('Access-Control-Allow-Origin: *');
    if ($datos === null) {                       // 204 (respuesta a OPTIONS): sin cuerpo y sin Content-Type
        ini_set('default_mimetype', '');
    } else {
        $cabeceras += ['Content-Type' => 'application/json; charset=utf-8'];
    }
    foreach ($cabeceras as $nombre => $valor) {
        header("$nombre: $valor");
    }
    // HEAD: las mismas cabeceras que GET, pero sin cuerpo
    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'HEAD') {
        return;
    }
    if ($datos !== null) {
        // JSON_UNESCAPED_UNICODE: "Vilaxoán" y no "Vilaxoán"; JSON_UNESCAPED_SLASHES: "/api/v1" y no "\/api\/v1"
        echo json_encode($datos, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR);
    }
}

// función responderError(ErrorApi $e): el error en formato application/problem+json
function responderError(ErrorApi $e): void
{
    $problema = ['type' => 'about:blank', 'title' => $e->titulo, 'status' => $e->estado];
    if ($e->detalle !== '') {
        $problema['detail'] = $e->detalle;
    }
    if ($e->errores !== []) {
        $problema['errors'] = $e->errores;       // qué le pasa a cada parámetro
    }
    $cabeceras = ['Content-Type' => 'application/problem+json; charset=utf-8'] + $e->cabeceras;
    // los errores no se guardan en caché
    $cabeceras['Cache-Control'] = 'no-store';
    responder($e->estado, $problema, $cabeceras);
}

// función rutaPedida(): string -> la ruta sin la consulta ni la carpeta del proyecto (/api/v1/lineas/2)
function rutaPedida(): string
{
    $ruta = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
    if (!is_string($ruta)) {
        return '/';
    }
    // Prefijos que se quitan del principio de la ruta:
    //  - con php -S, "/index.php" (URL sin reescribir: /index.php/api/v1/lineas);
    //  - con Apache (XAMPP), "/carpeta/public/index.php" (sin reescribir) o "/carpeta/public" (reescrita por el .htaccess).
    $prefijos = ['/index.php'];
    if (PHP_SAPI !== 'cli-server') {
        $script = $_SERVER['SCRIPT_NAME'] ?? '';
        $prefijos = [$script, rtrim(str_replace('\\', '/', dirname($script)), '/')];
    }
    foreach ($prefijos as $prefijo) {
        if ($prefijo !== '' && str_starts_with($ruta, $prefijo)) {
            $ruta = substr($ruta, strlen($prefijo));
            break;
        }
    }
    $ruta = rtrim($ruta, '/');
    return $ruta === '' ? '/' : $ruta;
}

// función parametro(string $nombre): ?string -> un parámetro de la consulta (400 si llega como array)
function parametro(string $nombre): ?string
{
    $valor = $_GET[$nombre] ?? null;
    if (is_array($valor)) {
        throw new ErrorApi(400, 'Parámetros no válidos', "«{$nombre}» debe ser un único valor",
            [$nombre => 'Debe ser un único valor, no una lista']);
    }
    return $valor;
}
