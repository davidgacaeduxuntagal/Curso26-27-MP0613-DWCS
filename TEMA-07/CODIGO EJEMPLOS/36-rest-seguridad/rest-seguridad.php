<?php
/*
 * 36-rest-seguridad/rest-seguridad.php
 *  SEGURIDAD DE UNA API: Basic, claves de API (hash y hash_equals), tokens JWT escritos a mano (crear, leer
 *  y atacar), 401 frente a 403, CORS y la verificación previa, límite de peticiones (429 + Retry-After),
 *  asignación masiva y clave de idempotencia, con la API REST de la tienda.
 *  Clases y funciones: Api\Jwt, Api\Middleware (cors, limitar, idPeticion), Tienda\ApiTienda (exigirRol,
 *  clienteDeClave), base64_encode, hash, hash_hmac, hash_equals, password_verify
 *  Ejecutar: php rest-seguridad.php (mejor con el depurador). Necesita la base de datos "proyecto"; los
 *  cambios se deshacen al terminar. Usuarios: admin / secreto (rol admin) y gestor / pass (rol gestor).
 *
 *  Cómo trabajar este fichero:
 *   1. Pon un punto de ruptura en la primera línea de código y ejecuta en modo depuración.
 *   2. Avanza con F10; F11 en Jwt::crear(), Jwt::verificar() y en las capas de Api\Middleware.
 *   3. Los comentarios a la derecha indican el resultado esperado.
 */
require_once __DIR__ . '/../09-comun-api/utilidades.php';

use Api\Jwt;
use Api\Middleware;
use Api\Peticion;
use Api\Respuesta;
use Api\Router;

const CLAVE = 'clave-secreta-de-ejemplo';
$ahora = 1797325200;                                                  // 15/12/2026 10:00 (fijo)
[$api] = apiTiendaDePrueba(CLAVE, $ahora);

// ---------------------------------------------------------------------------------------------
// Autenticación básica (Basic) — Usuario y contraseña en CADA petición, en base64
// ENLACE: https://developer.mozilla.org/es/docs/Web/HTTP/Authentication
// ENUNCIADO EJEMPLO: un programa antiguo de contabilidad se conecta con usuario y contraseña.
// NOTA: base64 NO es cifrado: cualquiera lo deshace. Solo es aceptable por HTTPS, y aun así la
//       contraseña viaja en cada petición. Por eso se prefiere cambiarla UNA vez por un token.
// ---------------------------------------------------------------------------------------------
titulo('Basic');
$cabecera = 'Basic ' . base64_encode('admin:secreto');
ver('Authorization', $cabecera);                             // "Basic YWRtaW46c2VjcmV0bw=="
ver('lo que lee cualquiera', base64_decode(substr($cabecera, 6))); // "admin:secreto"

// ---------------------------------------------------------------------------------------------
// Claves de API — Un secreto por aplicación cliente, en una cabecera
// ENLACE: https://owasp.org/API-Security/editions/2023/en/0xa2-broken-authentication/
// ENUNCIADO EJEMPLO: el programa del almacén consulta el stock; la clave de API la identifica.
// NOTA: la clave va en una cabecera (X-Api-Key), NO en la URL (?api_key=...): las URLs se guardan en los
//       registros del servidor y en el historial. En claves.php se guarda su HUELLA (sha256), como el hash
//       de una contraseña, y se compara con hash_equals: tarda lo mismo acierte o falle, y así un atacante
//       no puede adivinarla carácter a carácter midiendo tiempos. Una clave de API identifica a una
//       APLICACIÓN, no a una persona: nunca va en el JavaScript de una página (cualquiera la ve con F12).
// ---------------------------------------------------------------------------------------------
titulo('Claves de API');
ver('huella guardada', substr(hash('sha256', 'almacen-c4e8a1f07d3b9265'), 0, 16) . '...'); // "c25ea6eff48299ce..."
ver('clave buena', $api->clienteDeClave('almacen-c4e8a1f07d3b9265')); // (ver salida)
ver('clave falsa', $api->clienteDeClave('almacen-00000000'));          // NULL
$conClave = pedir($api, 'GET', '/api/v1/productos/1/stock/1', ['X-Api-Key' => 'almacen-c4e8a1f07d3b9265']);
ver('stock con la clave', [$conClave->estado, $conClave->datos()['unidades']]); // [200, 2]
ver('stock sin nada', pedir($api, 'GET', '/api/v1/productos/1/stock/1')->estado); // 401
ver('stock con una clave falsa', pedir($api, 'GET', '/api/v1/productos/1/stock/1', ['X-Api-Key' => 'inventada'])->estado); // 401

// ---------------------------------------------------------------------------------------------
// Tokens JWT — Iniciar sesión UNA vez y usar un token firmado
// ENLACE: https://www.rfc-editor.org/rfc/rfc7519
// ENLACE: https://www.php.net/manual/es/function.hash-hmac.php
// ENUNCIADO EJEMPLO: María entra en el panel de gestión con el usuario admin.
// NOTA: POST /auth/token comprueba la contraseña (password_verify con el hash de la tabla usuarios) y
//       devuelve un token con tres partes separadas por puntos: cabecera, datos y firma (HMAC-SHA256). Los
//       datos se LEEN sin la clave (no pongas nada secreto en ellos), pero no se pueden CAMBIAR sin ella.
//       Es "sin estado": el servidor no guarda sesiones, comprueba la firma en cada petición.
// ---------------------------------------------------------------------------------------------
titulo('JWT');
$login = pedir($api, 'POST', '/api/v1/auth/token', [], ['usuario' => 'admin', 'clave' => 'secreto']);
$token = $login->datos()['access_token'];
ver('respuesta', array_keys($login->datos()));               // ['token_type', 'access_token', 'expires_in']
[$cabeceraJwt, $datosJwt, $firma] = explode('.', $token);
ver('cabecera', Jwt::desdeBase64url($cabeceraJwt));          // "{"alg":"HS256","typ":"JWT"}"
ver('datos (los lee cualquiera)', Jwt::desdeBase64url($datosJwt)); // "{"sub":"admin","rol":"admin","iat":1797325200,"exp":1797328800}"
ver('verificar', Jwt::verificar($token, CLAVE, $ahora));              // (ver salida)
$mal = pedir($api, 'POST', '/api/v1/auth/token', [], ['usuario' => 'admin', 'clave' => '1234']);
ver('contraseña mal', [$mal->estado, $mal->datos()['title']]); // [401, 'Credenciales incorrectas']

// ---------------------------------------------------------------------------------------------
// Ataques al token — Cambiar los datos, quitar la firma, usarlo caducado
// ENLACE: https://cheatsheetseries.owasp.org/cheatsheets/JSON_Web_Token_for_Java_Cheat_Sheet.html
// ENUNCIADO EJEMPLO: Juan (rol "gestor") intenta hacerse admin editando su token.
// NOTA: si cambia un solo carácter de los datos, la firma ya no coincide. El truco de "alg": "none" (sin
//       firma) funciona contra servidores mal hechos: hay que exigir SIEMPRE el algoritmo esperado.
// ---------------------------------------------------------------------------------------------
titulo('Ataques al token');
$tokenGestor = pedir($api, 'POST', '/api/v1/auth/token', [], ['usuario' => 'gestor', 'clave' => 'pass'])->datos()['access_token'];
[$c, $d, $f] = explode('.', $tokenGestor);
$datosFalsos = Jwt::base64url(str_replace('"rol":"gestor"', '"rol":"admin"', Jwt::desdeBase64url($d)));
verError('rol cambiado a admin', fn() => Jwt::verificar("$c.$datosFalsos.$f", CLAVE, $ahora)); // "Api\ErrorHttp: 401 Token no válido: La firma no coincide"
$sinFirma = Jwt::base64url('{"alg":"none","typ":"JWT"}') . ".$datosFalsos.";
verError('alg none', fn() => Jwt::verificar($sinFirma, CLAVE, $ahora)); // "Api\ErrorHttp: 401 Token no válido: Algoritmo no admitido"
verError('dentro de 2 horas', fn() => Jwt::verificar($tokenGestor, CLAVE, $ahora + 7200)); // "Api\ErrorHttp: 401 Token caducado: Pide un token nuevo"
verError('otra clave', fn() => Jwt::verificar($tokenGestor, 'otra-clave', $ahora)); // "Api\ErrorHttp: 401 Token no válido: La firma no coincide"

// ---------------------------------------------------------------------------------------------
// 401 frente a 403 — "¿Quién eres?" frente a "Sé quién eres, pero no puedes"
// ENLACE: https://developer.mozilla.org/es/docs/Web/HTTP/Status/401
// ENLACE: https://developer.mozilla.org/es/docs/Web/HTTP/Status/403
// ENUNCIADO EJEMPLO: borrar un producto exige el rol admin; cambiar un precio, admin o gestor.
// NOTA: el nombre oficial de 401 es "Unauthorized", pero significa NO AUTENTICADO (falta el token o no
//       vale) y debe llevar WWW-Authenticate. 403 = autenticado pero sin permiso.
// ---------------------------------------------------------------------------------------------
titulo('401 y 403');
$sinToken = pedir($api, 'DELETE', '/api/v1/productos/5');
ver('sin token', [$sinToken->estado, $sinToken->cabecera('WWW-Authenticate')]); // [401, 'Bearer realm="tienda"']
$conGestor = pedir($api, 'DELETE', '/api/v1/productos/5', ['Authorization' => "Bearer $tokenGestor"]);
ver('rol gestor', [$conGestor->estado, $conGestor->datos()['detail']]); // [403, 'Tu rol (gestor) no permite esta operación']
$conAdmin = pedir($api, 'DELETE', '/api/v1/productos/5', ['Authorization' => "Bearer $token"]);
ver('rol admin', $conAdmin->estado);                         // 204
$gestorPatch = pedir($api, 'PATCH', '/api/v1/productos/6', ['Authorization' => "Bearer $tokenGestor"], ['pvp' => 259.0]);
ver('gestor cambia un precio (PATCH)', $gestorPatch->estado); // 200

// ---------------------------------------------------------------------------------------------
// CORS — Qué otras webs pueden llamar a la API desde el navegador
// ENLACE: https://developer.mozilla.org/es/docs/Web/HTTP/CORS
// ENUNCIADO EJEMPLO: la página de 38-cliente-fetch está en http://127.0.0.1:8038 y la API en http://127.0.0.1:8032.
// NOTA: CORS lo aplica el NAVEGADOR (un programa PHP o curl no lo mira). Antes de un PUT, un PATCH, un
//       DELETE o una petición con Authorization, el navegador manda un OPTIONS "de verificación"
//       (preflight). Si la respuesta no tiene Access-Control-Allow-Origin con su origen, el JavaScript no ve
//       la respuesta. Nunca "Access-Control-Allow-Origin: *" en una API con credenciales.
// ---------------------------------------------------------------------------------------------
titulo('CORS');
$router = $api->router()->usar(Middleware::cors(['http://127.0.0.1:8038']));
$preflight = pedir($router, 'OPTIONS', '/api/v1/productos/7', [
    'Origin' => 'http://127.0.0.1:8038', 'Access-Control-Request-Method' => 'PATCH', 'Access-Control-Request-Headers' => 'authorization, content-type',
]);
ver('preflight: estado', $preflight->estado);                // 204
ver('Allow-Origin', $preflight->cabecera('Access-Control-Allow-Origin')); // "http://127.0.0.1:8038"
ver('Allow-Methods', $preflight->cabecera('Access-Control-Allow-Methods')); // "GET, POST, PUT, PATCH, DELETE"
$deOtraWeb = pedir($router, 'OPTIONS', '/api/v1/productos/7', ['Origin' => 'https://web-maliciosa.example', 'Access-Control-Request-Method' => 'DELETE']);
ver('preflight desde otra web', $deOtraWeb->estado);         // 403
$getPermitido = pedir($router, 'GET', '/api/v1/productos/1', ['Origin' => 'http://127.0.0.1:8038']);
ver('GET: Allow-Origin', $getPermitido->cabecera('Access-Control-Allow-Origin')); // "http://127.0.0.1:8038"
$getOtro = pedir($router, 'GET', '/api/v1/productos/1', ['Origin' => 'https://web-maliciosa.example']);
ver('GET desde otra web: estado / Allow-Origin', [$getOtro->estado, $getOtro->cabecera('Access-Control-Allow-Origin')]); // [200, NULL]

// ---------------------------------------------------------------------------------------------
// Límite de peticiones (rate limiting) — 429 Too Many Requests y Retry-After
// ENLACE: https://developer.mozilla.org/es/docs/Web/HTTP/Status/429
// ENUNCIADO EJEMPLO: un programa mal hecho de una tienda asociada pide las familias 1000 veces por segundo.
// NOTA: "ventana fija": como mucho N peticiones por cliente cada S segundos. El cliente bien hecho lee
//       Retry-After y espera. Los contadores se guardan en un almacén compartido (aquí un ArrayObject; en la
//       API de verdad, un fichero: Api\AlmacenFichero; en producción, Redis). Open-Meteo hace lo mismo y lo
//       dice en las cabeceras X-RateLimit-* (01-open-meteo).
// ---------------------------------------------------------------------------------------------
titulo('Límite de peticiones');
$reloj = $ahora + 10;                                                 // 10 s después del inicio del minuto
$contadores = new ArrayObject();
$limitado = $api->router()->usar(Middleware::limitar(3, 60, $contadores, fn(Peticion $p) => $p->cabecera('X-Api-Key') ?? 'anónimo', function () use (&$reloj) {
    return $reloj;
}));
$estados = [];
for ($i = 1; $i <= 5; $i++) {
    $estados[] = pedir($limitado, 'GET', '/api/v1/familias', ['X-Api-Key' => 'asociada'])->estado;
}
ver('5 peticiones seguidas', $estados);                      // [200, 200, 200, 429, 429]
$bloqueada = pedir($limitado, 'GET', '/api/v1/familias', ['X-Api-Key' => 'asociada']);
ver('Retry-After', $bloqueada->cabecera('Retry-After'));     // "50"
ver('otro cliente', pedir($limitado, 'GET', '/api/v1/familias', ['X-Api-Key' => 'almacen'])->estado); // 200
$reloj += 60;                                                         // pasa un minuto
$otraVentana = pedir($limitado, 'GET', '/api/v1/familias', ['X-Api-Key' => 'asociada']);
ver('al minuto siguiente', [$otraVentana->estado, $otraVentana->cabecera('RateLimit-Remaining')]); // [200, '2']

// ---------------------------------------------------------------------------------------------
// No fiarse de lo que llega — Asignación masiva y campos que no se piden
// ENLACE: https://owasp.org/API-Security/editions/2023/en/0xa3-broken-object-property-level-authorization/
// ENUNCIADO EJEMPLO: alguien añade "id" y "oferta" al JSON de un producto nuevo.
// NOTA: nunca guardar "todo lo que llega" (un UPDATE con todos los campos del JSON): un cliente podría
//       cambiar campos que no debería. Se aceptan solo los campos conocidos (Tienda\ValidadorProducto); el de
//       solo lectura (id) se ignora y los desconocidos dan error.
// ---------------------------------------------------------------------------------------------
titulo('Asignación masiva');
$admin = ['Authorization' => "Bearer $token"];
$conTrampa = pedir($api, 'POST', '/api/v1/productos', $admin,
    ['nombre' => 'Raspberry Pi 5 8GB', 'nombre_corto' => 'RPI58GB', 'pvp' => 89.9, 'familia' => 'ORDENA', 'oferta' => true]);
ver('estado', $conTrampa->estado);                           // 422
ver('errores', $conTrampa->datos()['errores']);                       // (ver salida)
$sinTrampa = pedir($api, 'POST', '/api/v1/productos', $admin,
    ['id' => 1, 'nombre' => 'Raspberry Pi 5 8GB', 'nombre_corto' => 'RPI58GB', 'pvp' => 89.9, 'familia' => 'ORDENA']);
ver('id ignorado', [$sinTrampa->estado, $sinTrampa->datos()['id'] !== 1]); // [201, true]

// ---------------------------------------------------------------------------------------------
// Clave de idempotencia — Reintentar un POST sin crear dos veces lo mismo
// ENLACE: https://datatracker.ietf.org/doc/draft-ietf-httpapi-idempotency-key-header/
// ENUNCIADO EJEMPLO: el TPV de la tienda envía una venta, se corta la wifi y la reenvía.
// NOTA: el cliente genera una clave única por operación (Idempotency-Key). El servidor guarda la respuesta
//       de esa clave y, si la vuelve a ver, devuelve la MISMA respuesta sin repetir la acción. Lo usan las
//       pasarelas de pago (Stripe, Redsys...).
// ---------------------------------------------------------------------------------------------
titulo('Idempotency-Key');
$ventas = [];
$guardadas = [];
$tpv = new Router();
$tpv->usar(function (Peticion $p, callable $siguiente) use (&$guardadas): Respuesta {
    $clave = $p->cabecera('Idempotency-Key');
    if ($p->metodo !== 'POST' || $clave === null) {
        return $siguiente($p);
    }
    if (isset($guardadas[$clave])) {                                  // ya visto: la misma respuesta, sin repetir
        return $guardadas[$clave]->con('Idempotent-Replayed', 'true');
    }
    $guardadas[$clave] = $siguiente($p);                              // la primera vez se ejecuta y se guarda
    return $guardadas[$clave];
});
$tpv->post('/ventas', function (Peticion $p) use (&$ventas): Respuesta {
    $id = count($ventas) + 1;
    $ventas[$id] = $p->json();
    return Respuesta::json(['id' => $id], 201, ['Location' => "/ventas/$id"]);
});
$clave = 'tpv1-2026-12-15-0001';
$primera = pedir($tpv, 'POST', '/ventas', ['Idempotency-Key' => $clave], ['tienda' => 1, 'productos' => [8, 10]]);
$reintento = pedir($tpv, 'POST', '/ventas', ['Idempotency-Key' => $clave], ['tienda' => 1, 'productos' => [8, 10]]);
ver('ids devueltos', [$primera->datos()['id'], $reintento->datos()['id']]); // [1, 1]
ver('ventas creadas', count($ventas));                       // 1

// ---------------------------------------------------------------------------------------------
// Aplicación — La API con todas las capas, como en 32-api-tienda/public/index.php
// ENUNCIADO EJEMPLO: una petición de la página de gestión: preflight, token y cambio de precio.
// NOTA: el orden de las capas importa: X-Request-Id (la más externa, lo registra todo), CORS, límite y,
//       dentro, la ruta con su autenticación.
// ---------------------------------------------------------------------------------------------
titulo('Aplicación');
$registro = [];
$completa = $api->router()
    ->usar(Middleware::idPeticion(function (string $linea) use (&$registro) {
        $registro[] = preg_replace('/ \(.*$/', '', $linea);           // sin el tiempo: varía en cada ejecución
    }))
    ->usar(Middleware::cors(['http://127.0.0.1:8038']))
    ->usar(Middleware::limitar(100, 60, new ArrayObject(), fn() => '127.0.0.1', fn() => $ahora));
$origen = ['Origin' => 'http://127.0.0.1:8038'];
pedir($completa, 'OPTIONS', '/api/v1/productos/7', $origen + ['Access-Control-Request-Method' => 'PATCH', 'X-Request-Id' => 'web-0001-preflight']);
$tokenWeb = pedir($completa, 'POST', '/api/v1/auth/token', $origen + ['X-Request-Id' => 'web-0002-login'], ['usuario' => 'gestor', 'clave' => 'pass'])->datos()['access_token'];
$cambio = pedir($completa, 'PATCH', '/api/v1/productos/7', $origen + ['Authorization' => "Bearer $tokenWeb", 'X-Request-Id' => 'web-0003-precio'], ['pvp' => 189.9]);
ver('precio nuevo', $cambio->datos()['pvp']);                // 189.9
ver('cabeceras de seguridad', [$cambio->cabecera('Access-Control-Allow-Origin'), $cambio->cabecera('RateLimit-Remaining')]); // ['http://127.0.0.1:8038', '98']
ver('registro del servidor', $registro);                              // (ver salida)
