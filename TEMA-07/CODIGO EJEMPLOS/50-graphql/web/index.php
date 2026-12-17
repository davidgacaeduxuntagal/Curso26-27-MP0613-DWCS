<?php
/*
 * 50-graphql/web/index.php
 *  La carta del Bar Baio como API GraphQL: UN solo punto de entrada (POST /graphql) que recibe
 *      {"query": "...", "variables": {...}, "operationName": "..."}
 *  y responde {"data": ...} y/o {"errors": [...]}. La base de datos es SQLite (web/datos/baio-web.sqlite:
 *  bórrala para volver a la carta inicial).
 *
 *  Arrancar (desde esta carpeta):    php -S 127.0.0.1:8050 index.php
 *  Abrir http://127.0.0.1:8050/ : un explorador sencillo para escribir consultas.
 *  Mutaciones protegidas (cambiarPrecio): Authorization: Bearer <token>. El token se pide en POST /token con
 *  {"usuario": "maria", "clave": "baio-admin"} (o carlos / baio-sala); el explorador tiene un botón.
 */
declare(strict_types=1);

if (PHP_SAPI === 'cli-server' && is_file(__DIR__ . parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH))) {
    return false;
}

require_once __DIR__ . '/../../09-comun-api/utilidades.php';

use Api\ErrorHttp;
use Api\Jwt;
use Baio\BaseDatos;
use Baio\EsquemaGraphQL;
use Baio\RepositorioPlatos;
use GraphQL\GraphQL;
use GraphQL\Validator\DocumentValidator;
use GraphQL\Validator\Rules\QueryComplexity;
use GraphQL\Validator\Rules\QueryDepth;

ini_set('display_errors', '0');
$ruta = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
$metodo = $_SERVER['REQUEST_METHOD'] ?? 'GET';

if ($ruta === '/' && $metodo === 'GET') {
    readfile(__DIR__ . '/explorador.html');
    return;
}
header('Content-Type: application/json; charset=utf-8');
$claveJwt = getenv('BAIO_JWT') ?: 'clave-de-desarrollo-cambiala-en-produccion';     // en producción, fuera del código
$repositorio = new RepositorioPlatos(BaseDatos::abrir(getenv('BAIO_BD') ?: rutaDatos('baio-web.sqlite')));
if ($ruta === '/token' && $metodo === 'POST') {             // usuario y contraseña -> token JWT (como en una API REST)
    $datos = json_decode((string) file_get_contents('php://input'), true);
    $usuario = is_array($datos) && is_string($datos['usuario'] ?? null) ? $datos['usuario'] : '';
    $rol = $repositorio->comprobarUsuario($usuario, is_string($datos['clave'] ?? null) ? $datos['clave'] : '');
    if ($rol === null) {
        http_response_code(401);
        echo json_encode(['errors' => [['message' => 'Usuario o contraseña no válidos']]], JSON_UNESCAPED_UNICODE);
        return;
    }
    echo json_encode(['access_token' => Jwt::crear(['sub' => $usuario, 'rol' => $rol], $claveJwt)]);
    return;
}
if ($ruta !== '/graphql') {
    http_response_code(404);
    echo json_encode(['errors' => [['message' => 'La API está en /graphql']]]);
    return;
}
if ($metodo !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
    echo json_encode(['errors' => [['message' => 'Usa POST con un JSON {"query": ...}']]]);
    return;
}

// 1) Leer la petición
$entrada = json_decode((string) file_get_contents('php://input'), true);
if (!is_array($entrada) || !is_string($entrada['query'] ?? null)) {
    http_response_code(400);
    echo json_encode(['errors' => [['message' => 'Envía un JSON con el campo "query"']]]);
    return;
}
$variables = is_array($entrada['variables'] ?? null) ? $entrada['variables'] : null;
$operacion = is_string($entrada['operationName'] ?? null) ? $entrada['operationName'] : null;

// 2) Contexto: el usuario del token (si lo hay). Un token mal formado no es un error GraphQL: es un 401.
$contexto = ['usuario' => null];
$autorizacion = $_SERVER['HTTP_AUTHORIZATION'] ?? '';
if (preg_match('/^Bearer\s+(\S+)$/i', $autorizacion, $m)) {
    try {
        $contexto['usuario'] = Jwt::verificar($m[1], $claveJwt);
    } catch (ErrorHttp $error) {
        http_response_code(401);
        echo json_encode(['errors' => [['message' => $error->titulo]]], JSON_UNESCAPED_UNICODE);
        return;
    }
}

// 3) Protecciones: consultas demasiado profundas o costosas se rechazan ANTES de ejecutarlas
//    (webonyx cuenta la profundidad sin el primer campo ni los campos finales: { a { b { c } } } = 1)
DocumentValidator::addRule(new QueryDepth(4));
DocumentValidator::addRule(new QueryComplexity(300));

// 4) Ejecutar
$esquema = EsquemaGraphQL::crear($repositorio);
$resultado = GraphQL::executeQuery($esquema, $entrada['query'], null, $contexto, $variables, $operacion);

// GraphQL responde 200 aunque haya errores en "errors" (pueden convivir con datos parciales en "data")
echo json_encode($resultado->toArray(), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
