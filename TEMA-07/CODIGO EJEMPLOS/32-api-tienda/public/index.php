<?php
/*
 * 32-api-tienda/public/index.php
 *  La API REST de la tienda funcionando de verdad, con un único punto de entrada ("front controller"):
 *  TODAS las peticiones llegan aquí, se convierten en un objeto Api\Peticion, el router elige la acción de
 *  Tienda\ApiTienda y la Api\Respuesta se envía. Alrededor de las rutas, tres capas (middleware):
 *  identificador de petición + registro, CORS y límite de peticiones.
 *
 *  Arrancar (desde la carpeta 32-api-tienda):     php -S 127.0.0.1:8032 -t public public/index.php
 *    - el último argumento hace que php -S pase TODAS las peticiones por este fichero (también las que
 *      tienen un punto); los ficheros que existen (docs.html, openapi.yaml) se sirven tal cual (return false).
 *  Con Apache: el .htaccess de esta carpeta redirige todo a index.php (mod_rewrite). Sin reescritura también
 *  funciona con index.php en la URL: http://localhost/.../32-api-tienda/public/index.php/api/v1/familias
 *
 *  Probar:  http://127.0.0.1:8032/api/v1/familias     http://127.0.0.1:8032/docs.html (Swagger UI)
 *           ../peticiones.http (extensión REST Client de VS Code)     curl -i http://127.0.0.1:8032/api/v1/productos/1
 *  Necesita la base de datos "proyecto" (CODIGO EJEMPLOS/datos) y claves.php (copia de claves.ejemplo.php).
 *  Usuarios: admin / secreto (rol admin) y gestor / pass (rol gestor).
 */
declare(strict_types=1);

if (PHP_SAPI === 'cli-server' && is_file(__DIR__ . parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH))) {
    return false;                                               // docs.html, openapi.yaml...: los sirve php -S
}

require __DIR__ . '/../vendor/autoload.php';

use Api\AlmacenFichero;
use Api\ErrorHttp;
use Api\Middleware;
use Api\Peticion;
use Api\Respuesta;
use Tienda\ApiTienda;

header_remove('X-Powered-By');                                 // no dar pistas de la tecnología del servidor
ini_set('display_errors', '0');                                 // una API nunca enseña errores de PHP en la respuesta

// Las webs (otros orígenes) cuyo JavaScript puede llamar a la API: la página con fetch de 38-cliente-fetch
const ORIGENES_CORS = ['http://127.0.0.1:8038', 'http://localhost:8038'];
const PETICIONES_POR_MINUTO = 120;

$carpetaDatos = __DIR__ . '/../datos';                          // registro y contadores (fuera de public/)
if (!is_dir($carpetaDatos)) {
    mkdir($carpetaDatos, 0777, true);
}
$registrar = fn(string $linea) => file_put_contents("$carpetaDatos/api.log", date('c') . " $linea\n", FILE_APPEND | LOCK_EX);

$base = PHP_SAPI === 'cli-server' ? '' : rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');   // la subcarpeta con Apache
$peticion = Peticion::desdeGlobales($base);

try {
    $router = ApiTienda::crear()->router();                     // conecta con la base de datos
} catch (Throwable $e) {                                        // sin base de datos o sin claves.php: 503 sin detalles
    $registrar('ERROR al arrancar: ' . $e->getMessage());
    (new ErrorHttp(503, 'Servicio no disponible', 'La API no puede atender peticiones ahora mismo', [], ['Retry-After' => '60']))
        ->aRespuesta()->enviar();
    return;
}
$router->get('/', fn() => new Respuesta(301, ['Location' => '/api/v1/']));   // la raíz lleva al índice de la API

// Las capas: la primera que se añade es la más externa (el registro lo ve todo, también los 429)
$router->usar(Middleware::idPeticion($registrar));
$router->usar(Middleware::cors(ORIGENES_CORS));
$router->usar(Middleware::limitar(
    PETICIONES_POR_MINUTO, 60,
    new AlmacenFichero("$carpetaDatos/limites.json"),
    fn(Peticion $p) => $p->cabecera('X-Api-Key') !== null ? 'clave:' . hash('sha256', $p->cabecera('X-Api-Key')) : 'ip:' . ($_SERVER['REMOTE_ADDR'] ?? '?'),
    fn() => time()
));

$respuesta = $router->despachar($peticion);
if ($router->ultimoError !== null) {                            // un 500: el detalle, solo en el registro
    $registrar('ERROR ' . $router->ultimoError);
}
$respuesta->enviar();
