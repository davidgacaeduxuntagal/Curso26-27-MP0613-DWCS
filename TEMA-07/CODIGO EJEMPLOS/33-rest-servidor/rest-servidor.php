<?php
/*
 * 33-rest-servidor/rest-servidor.php
 *  PROGRAMAR UNA API REST EN PHP (EL SERVIDOR): router, 404/405/OPTIONS/HEAD, leer JSON, validar (422 con
 *  Problem Details), 201 + Location, 204, 500 sin detalles, middleware y front controller. Al final, la API
 *  REST de la tienda (Tienda\ApiTienda, carpeta 32-api-tienda) con la base de datos de verdad.
 *  Clases y funciones: Api\Router (agregar, get, post, despachar, usar), Api\Peticion (json,
 *  desdeGlobales), Api\Respuesta (json, vacia), Api\ErrorHttp, json_decode (JSON_THROW_ON_ERROR),
 *  php://input, preg_match, DateTimeImmutable::createFromFormat
 *  Ejecutar: php rest-servidor.php (mejor con el depurador). El último bloque necesita la base de datos
 *  "proyecto" (carpeta datos); sus cambios se deshacen al terminar.
 *
 *  Una API en PHP tiene un único punto de entrada (front controller: index.php) que recibe TODAS las
 *  peticiones. Un ROUTER mira el método y la ruta y llama a la función que corresponde; la función
 *  lee el JSON de entrada, lo valida y devuelve una respuesta con el código adecuado. Los errores se
 *  devuelven en un formato estándar: Problem Details (application/problem+json, RFC 9457).
 *  Aquí se construye paso a paso, en memoria, la API de RESERVAS del Bar Baio (la del ejercicio resuelto,
 *  41-ejercicio-reservas) y al final se usa la de la tienda, hecha con las mismas piezas.
 *
 *  Cómo trabajar este fichero:
 *   1. Pon un punto de ruptura en la primera línea de código y ejecuta en modo depuración.
 *   2. Avanza con F10; en las llamadas a pedir() usa F11 para entrar en Router::despachar() y ver
 *      cómo se elige la ruta y se ejecuta la acción.
 *   3. Los comentarios a la derecha indican el resultado esperado.
 */
require_once __DIR__ . '/../09-comun-api/utilidades.php';

use Api\ErrorHttp;
use Api\Peticion;
use Api\Respuesta;
use Api\Router;

// Los "datos" de la API: reservas en memoria (en una API real, una base de datos)
$reservas = [
    1 => ['id' => 1, 'nombre' => 'Uxía', 'fecha' => '2026-10-24', 'hora' => '21:30', 'personas' => 4],
    2 => ['id' => 2, 'nombre' => 'Brais', 'fecha' => '2026-10-24', 'hora' => '14:00', 'personas' => 2],
];

// ---------------------------------------------------------------------------------------------
// Router — Registrar rutas (método + patrón) y despachar una petición
// ENLACE: https://www.php-fig.org/psr/psr-7/ (cómo representan los frameworks peticiones y respuestas)
// ENUNCIADO EJEMPLO: las dos primeras rutas de la API de reservas: la lista y una reserva.
// NOTA: {id:\d+} es un parámetro con una expresión regular: /reservas/abc NO coincide (404). La
//       acción recibe la Peticion; si devuelve un array, el router lo convierte en JSON con 200.
// ---------------------------------------------------------------------------------------------
titulo('Router');
$router = new Router();
$router->get('/reservas', fn(Peticion $p) => ['datos' => array_values($reservas)]);
$router->get('/reservas/{id:\d+}', function (Peticion $p) use (&$reservas): Respuesta {
    $id = (int) $p->parametros['id'];
    if (!isset($reservas[$id])) {
        throw new ErrorHttp(404, 'No encontrada', "No existe la reserva $id");
    }
    return Respuesta::json($reservas[$id]);
});
$lista = pedir($router, 'GET', '/reservas');
ver('GET /reservas', $lista->estado);                        // 200
ver('cuántas', count($lista->datos()['datos']));             // 2
$una = pedir($router, 'GET', '/reservas/2');
ver('GET /reservas/2', $una->cuerpo);                        // "{"id":2,"nombre":"Brais","fecha":"2026-10-24","hora":"14:00","personas":2}"
ver('rutas registradas', $router->rutas());                  // ['GET /reservas', 'GET /reservas/{id:\\d+}']

// ---------------------------------------------------------------------------------------------
// 404, 405, OPTIONS y HEAD — Lo que el router responde solo
// ENLACE: https://developer.mozilla.org/es/docs/Web/HTTP/Status/405
// ENUNCIADO EJEMPLO: alguien prueba DELETE /reservas (borrar TODAS) y un buscador hace HEAD.
// NOTA: 404 = esa ruta no existe; 405 = la ruta existe pero no con ese método (y la cabecera Allow
//       dice cuáles valen). Los errores salen en application/problem+json.
// ---------------------------------------------------------------------------------------------
titulo('Errores del router');
$noExiste = pedir($router, 'GET', '/reservas/99');
ver('GET /reservas/99', $noExiste->estado);                  // 404
ver('Content-Type', $noExiste->cabecera('Content-Type'));    // "application/problem+json; charset=utf-8"
ver('cuerpo', $noExiste->cuerpo);                            // "{"type":"about:blank","title":"No encontrada","status":404,"detail":"No existe la reserva 99"}"
ver('GET /reservas/abc', pedir($router, 'GET', '/reservas/abc')->estado); // 404
$borrarTodo = pedir($router, 'DELETE', '/reservas');
ver('DELETE /reservas', $borrarTodo->estado);                // 405
ver('Allow', $borrarTodo->cabecera('Allow'));                // "GET, HEAD, OPTIONS"
ver('OPTIONS /reservas/1', pedir($router, 'OPTIONS', '/reservas/1')->cabecera('Allow')); // "GET, HEAD, OPTIONS"
$cabeza = pedir($router, 'HEAD', '/reservas/1');
ver('HEAD: estado y cuerpo', [$cabeza->estado, $cabeza->cuerpo]); // [200, '']

// ---------------------------------------------------------------------------------------------
// Leer el cuerpo JSON — php://input, Content-Type y JSON_THROW_ON_ERROR
// ENLACE: https://www.php.net/manual/es/wrappers.php.php
// ENLACE: https://www.php.net/manual/es/function.json-decode.php
// ENUNCIADO EJEMPLO: la app envía la reserva nueva en JSON.
// NOTA: $_POST SOLO se rellena con formularios (application/x-www-form-urlencoded o multipart). Un
//       JSON se lee "en bruto" con file_get_contents('php://input') y se decodifica. Peticion::json()
//       lo hace y lanza ErrorHttp 415 (no es JSON) o 400 (JSON roto).
// ---------------------------------------------------------------------------------------------
titulo('Leer JSON');
$bien = Peticion::de('POST', '/reservas', [], ['nombre' => 'Ana', 'personas' => 3]);
ver('json()', $bien->json());                                // (ver salida)
$sinTipo = Peticion::de('POST', '/reservas', [], '{"nombre":"Ana"}');   // texto sin Content-Type
verError('sin Content-Type', fn() => $sinTipo->json());      // (ver salida)
$roto = Peticion::de('POST', '/reservas', ['Content-Type' => 'application/json'], '{"nombre": "Ana",}');
verError('JSON roto', fn() => $roto->json());                // "Api\ErrorHttp: 400 JSON mal formado: Syntax error"
$lista = Peticion::de('POST', '/reservas', ['Content-Type' => 'application/json'], '[1, 2, 3]');
verError('una lista', fn() => $lista->json());               // "Api\ErrorHttp: 400 JSON mal formado: Se esperaba un objeto JSON {...}"

// ---------------------------------------------------------------------------------------------
// Validar y responder 422 — Un error por campo, con Problem Details (RFC 9457)
// ENLACE: https://www.rfc-editor.org/rfc/rfc9457
// ENLACE: https://www.php.net/manual/es/datetimeimmutable.createfromformat.php
// ENUNCIADO EJEMPLO: no se admiten reservas de más de 12 personas ni fuera del horario de cocina.
// NOTA: 400 = la petición está mal hecha (JSON roto, parámetro imposible); 422 = se entiende pero los
//       datos no cumplen las reglas. Comprueba también los TIPOS: "4" (texto) no es 4.
// ---------------------------------------------------------------------------------------------
titulo('Validar');
function validarReserva(array $datos, string $hoy = '2026-10-23'): array
{
    $errores = [];
    $nombre = $datos['nombre'] ?? null;
    if (!is_string($nombre) || mb_strlen(trim($nombre)) < 2 || mb_strlen(trim($nombre)) > 40) {
        $errores['nombre'] = 'Obligatorio, de 2 a 40 caracteres';
    }
    $personas = $datos['personas'] ?? null;
    if (!is_int($personas) || $personas < 1 || $personas > 12) {
        $errores['personas'] = 'Un número entero de 1 a 12';
    }
    $fecha = is_string($datos['fecha'] ?? null) ? DateTimeImmutable::createFromFormat('!Y-m-d', $datos['fecha']) : false;
    if ($fecha === false || $fecha->format('Y-m-d') !== $datos['fecha'] || $datos['fecha'] < $hoy) {
        $errores['fecha'] = 'Una fecha AAAA-MM-DD desde hoy';
    }
    $hora = $datos['hora'] ?? null;
    $enHorario = is_string($hora) && preg_match('/^\d\d:\d\d$/', $hora)
        && ($hora >= '13:00' && $hora <= '15:30' || $hora >= '20:00' && $hora <= '23:00');
    if (!$enHorario) {
        $errores['hora'] = 'De 13:00 a 15:30 o de 20:00 a 23:00';
    }
    return $errores;
}
ver('válida', validarReserva(['nombre' => 'Ana', 'personas' => 3, 'fecha' => '2026-10-25', 'hora' => '21:00'])); // []
$errores = validarReserva(['nombre' => 'A', 'personas' => '3', 'fecha' => '2026-02-30', 'hora' => '17:00']);
ver('errores', $errores);                                              // (ver salida)
$problema = (new ErrorHttp(422, 'Datos no válidos', 'Revisa los campos marcados', ['errores' => $errores]))->aRespuesta();
verHttp('respuesta 422', $problema);

// ---------------------------------------------------------------------------------------------
// Crear (POST) y borrar (DELETE) — 201 + Location y 204 sin cuerpo
// ENLACE: https://developer.mozilla.org/es/docs/Web/HTTP/Status/201
// ENLACE: https://developer.mozilla.org/es/docs/Web/HTTP/Status/204
// ENUNCIADO EJEMPLO: la app crea una reserva y después el cliente la anula.
// NOTA: el servidor elige el id; la respuesta lo dice en la cabecera Location y devuelve el recurso
//       creado (así el cliente no tiene que pedirlo otra vez).
// ---------------------------------------------------------------------------------------------
titulo('Crear y borrar');
$router->post('/reservas', function (Peticion $p) use (&$reservas): Respuesta {
    $datos = $p->json();
    $errores = validarReserva($datos);
    if ($errores !== []) {
        throw new ErrorHttp(422, 'Datos no válidos', 'Revisa los campos marcados', ['errores' => $errores]);
    }
    $id = max(array_keys($reservas) ?: [0]) + 1;
    $reservas[$id] = ['id' => $id, 'nombre' => trim($datos['nombre']), 'fecha' => $datos['fecha'], 'hora' => $datos['hora'], 'personas' => $datos['personas']];
    return Respuesta::json($reservas[$id], 201, ['Location' => "/reservas/$id"]);
});
$router->delete('/reservas/{id:\d+}', function (Peticion $p) use (&$reservas): Respuesta {
    $id = (int) $p->parametros['id'];
    if (!isset($reservas[$id])) {
        throw new ErrorHttp(404, 'No encontrada', "No existe la reserva $id");
    }
    unset($reservas[$id]);
    return Respuesta::vacia(204);
});
$creada = pedir($router, 'POST', '/reservas', [], ['nombre' => 'Carlos', 'personas' => 6, 'fecha' => '2026-10-31', 'hora' => '22:00']);
ver('POST: estado', $creada->estado);                        // 201
ver('POST: Location', $creada->cabecera('Location'));        // "/reservas/3"
$mal = pedir($router, 'POST', '/reservas', [], ['nombre' => 'Carlos', 'personas' => 20]);
ver('POST mal: estado', $mal->estado);                       // 422
ver('POST mal: campos', array_keys($mal->datos()['errores'])); // ['personas', 'fecha', 'hora']
$borrada = pedir($router, 'DELETE', '/reservas/3');
ver('DELETE: estado y cuerpo', [$borrada->estado, $borrada->cuerpo]); // [204, '']
ver('DELETE otra vez', pedir($router, 'DELETE', '/reservas/3')->estado); // 404

// ---------------------------------------------------------------------------------------------
// Errores inesperados — 500 sin detalles para el cliente, con detalles para el registro
// ENLACE: https://owasp.org/API-Security/editions/2023/en/0xa8-security-misconfiguration/
// ENUNCIADO EJEMPLO: se cae la base de datos en mitad de una petición.
// NOTA: nunca enviar al cliente el mensaje de la excepción, la traza o la consulta SQL: dan pistas a
//       un atacante. Se responde un 500 genérico y el detalle se guarda en el registro del servidor.
// ---------------------------------------------------------------------------------------------
titulo('Errores inesperados');
$router->get('/estadisticas', function (): array {
    throw new PDOException("SQLSTATE[HY000] [2002] No se puede conectar a 'baio'@'10.0.0.5'");
});
$fallo = pedir($router, 'GET', '/estadisticas');
ver('estado', $fallo->estado);                               // 500
ver('lo que ve el cliente', $fallo->datos()['detail']);      // "Inténtalo más tarde"
ver('lo que se registra', $router->ultimoError->getMessage()); // "SQLSTATE[HY000] [2002] No se puede conectar a 'baio'@'10.0.0.5'"

// ---------------------------------------------------------------------------------------------
// Middleware — Una capa que envuelve a todas las rutas
// ENLACE: https://www.slimframework.com/docs/v4/concepts/middleware.html
// ENUNCIADO EJEMPLO: medir cuánto tarda cada petición y avisar en una cabecera.
// NOTA: el middleware recibe la petición y $siguiente: puede cortar (responder él) o continuar y
//       retocar la respuesta. Así se hacen CORS, autenticación o el límite de peticiones (36-rest-seguridad).
// ---------------------------------------------------------------------------------------------
titulo('Middleware');
$registro = [];
$router->usar(function (Peticion $p, callable $siguiente) use (&$registro): Respuesta {
    $respuesta = $siguiente($p);                                       // lo de dentro: la ruta
    $registro[] = "{$p->metodo} {$p->ruta} -> {$respuesta->estado}";
    return $respuesta->con('X-Api', 'baio-reservas');
});
pedir($router, 'GET', '/reservas/1');
pedir($router, 'GET', '/reservas/7');
ver('registro', $registro);                                  // ['GET /reservas/1 -> 200', 'GET /reservas/7 -> 404']
ver('X-Api', pedir($router, 'GET', '/reservas')->cabecera('X-Api')); // "baio-reservas"

// ---------------------------------------------------------------------------------------------
// Front controller — De $_SERVER y php://input a un objeto Peticion
// ENLACE: https://www.php.net/manual/es/reserved.variables.server.php
// ENUNCIADO EJEMPLO: el public/index.php de 32-api-tienda, que recibe todas las peticiones.
// NOTA: en Apache se redirige todo a index.php con un .htaccess (RewriteRule); con el servidor de
//       PHP: php -S 127.0.0.1:8032 -t public public/index.php. Aquí simulamos lo que llegaría en $_SERVER.
//       Las cabeceras llegan como HTTP_NOMBRE (HTTP_ACCEPT_LANGUAGE); Content-Type, como CONTENT_TYPE.
// ---------------------------------------------------------------------------------------------
titulo('Front controller');
$_SERVER['REQUEST_METHOD'] = 'GET';
$_SERVER['REQUEST_URI'] = '/bar/api/reservas/1?formato=corto';
$_SERVER['HTTP_ACCEPT'] = 'application/json';
$_GET = ['formato' => 'corto'];
$desdeApache = Peticion::desdeGlobales('/bar/api');                    // la API está en esa subcarpeta
ver('ruta', $desdeApache->ruta);                             // "/reservas/1"
ver('consulta', $desdeApache->consulta);                     // (ver salida)
ver('accept', $desdeApache->cabecera('Accept'));             // "application/json"
$_SERVER['REQUEST_URI'] = '/index.php/reservas/2';                     // sin .htaccess también funciona
ver('con index.php', Peticion::desdeGlobales()->ruta);       // "/reservas/2"
ver('respuesta', $router->despachar(Peticion::desdeGlobales())->datos()['nombre']); // "Brais"

// ---------------------------------------------------------------------------------------------
// Aplicación — La API REST de la tienda (Tienda\ApiTienda) con la base de datos "proyecto"
// ENUNCIADO EJEMPLO: la API que funciona de verdad en 32-api-tienda (php -S 127.0.0.1:8032 -t public public/index.php).
// NOTA: entra con F11 en despachar() y en las acciones de 32-api-tienda/src/ApiTienda.php: verás las mismas
//       piezas de este fichero, más paginación (34), ETag (35) y autenticación (36). Los cambios se hacen
//       dentro de una transacción que se deshace al terminar (apiTiendaDePrueba, en utilidades.php).
// ---------------------------------------------------------------------------------------------
titulo('Aplicación');
[$tienda] = apiTiendaDePrueba();
foreach ($tienda->router()->rutas() as $ruta) {
    echo '  ', $ruta, nl();
}
ver('GET /api/v1/productos/1: pvp', pedir($tienda, 'GET', '/api/v1/productos/1')->datos()['pvp']); // 270.0
ver('GET /api/v1/familias (las 3 primeras)', array_slice(array_column(pedir($tienda, 'GET', '/api/v1/familias')->datos()['datos'], 'cod'), 0, 3)); // ['CAMARA', 'CONSOL', 'MULTIF']
$token = pedir($tienda, 'POST', '/api/v1/auth/token', [], ['usuario' => 'admin', 'clave' => 'secreto'])->datos()['access_token'];
$nuevo = pedir($tienda, 'POST', '/api/v1/productos', ['Authorization' => "Bearer $token"],
    ['nombre' => 'Raspberry Pi 5 8GB', 'nombre_corto' => 'RPI58GB', 'pvp' => 89.9, 'familia' => 'ORDENA']);
ver('POST /api/v1/productos', [$nuevo->estado, $nuevo->datos()['nombre_corto']]); // [201, 'RPI58GB']
ver('Location', $nuevo->cabecera('Location'));               // "/api/v1/productos/27" (o el siguiente número libre)
$mal = pedir($tienda, 'POST', '/api/v1/productos', ['Authorization' => "Bearer $token"], ['nombre' => 'Raspberry Pi 5', 'pvp' => '89,90']);
ver('POST con datos mal', [$mal->estado, $mal->datos()['errores']]); // (ver salida)
ver('DELETE del nuevo', pedir($tienda, 'DELETE', $nuevo->cabecera('Location'), ['Authorization' => "Bearer $token"])->estado); // 204
