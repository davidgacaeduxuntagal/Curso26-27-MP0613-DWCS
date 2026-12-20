<?php
/*
 * 02-http-mensajes/http-mensajes.php
 *  HTTP, EL IDIOMA DE LAS APIs: la petición y la respuesta, los métodos, los códigos de estado, las
 *  cabeceras y la negociación de contenido.
 *  Clases y funciones: Api\Peticion, Api\Respuesta (09-comun-api/src/Api), verHttp, http_response_code,
 *  header, parse_url, parse_str, http_build_query, preg_split
 *  Ejecutar: php http-mensajes.php (mejor con el depurador de VS Code, paso a paso). No usa la red.
 *
 *  Una API web es un programa que no devuelve páginas para personas sino DATOS para otros programas.
 *  Casi todas hablan HTTP: el cliente manda una PETICIÓN (método, ruta, cabeceras, cuerpo) y el
 *  servidor contesta con una RESPUESTA (código de estado, cabeceras, cuerpo). Aquí las peticiones y las
 *  respuestas son objetos (Api\Peticion y Api\Respuesta, en 09-comun-api/src/Api) para poder verlas en el depurador
 *  sin necesidad de un servidor web.
 *
 *  Cómo trabajar este fichero:
 *   1. Pon un punto de ruptura en la primera línea de código y ejecuta en modo depuración.
 *   2. Avanza con F10 y observa en el panel VARIABLES cómo cambian las variables; usa F11 para entrar
 *      en los métodos de las clases.
 *   3. Los comentarios a la derecha indican el resultado esperado.
 */
require_once __DIR__ . '/../09-comun-api/utilidades.php';

use Api\Peticion;
use Api\Respuesta;

// ---------------------------------------------------------------------------------------------
// La petición HTTP — Método + ruta + cabeceras + cuerpo
// ENLACE: https://developer.mozilla.org/es/docs/Web/HTTP/Overview
// ENUNCIADO EJEMPLO: la app del móvil de la tienda pide la ficha del producto 3 en JSON.
// NOTA: lo que viaja por la red es TEXTO: una primera línea (método, ruta, versión), las cabeceras
//       "Nombre: valor" y, tras una línea en blanco, el cuerpo (vacío en un GET).
// ---------------------------------------------------------------------------------------------
titulo('La petición');
$peticion = Peticion::de('GET', '/productos/3?idioma=gl', ['Accept' => 'application/json', 'User-Agent' => 'TiendaApp/2.1']);
ver('método', $peticion->metodo);                            // "GET"
ver('ruta', $peticion->ruta);                                // "/productos/3"
ver('consulta', $peticion->consulta);                        // (ver salida)
ver('Accept', $peticion->cabecera('accept'));                // "application/json"
verHttp('lo que viaja por la red', $peticion);

// ---------------------------------------------------------------------------------------------
// La respuesta HTTP — Código de estado + cabeceras + cuerpo
// ENLACE: https://developer.mozilla.org/es/docs/Web/HTTP/Messages
// ENUNCIADO EJEMPLO: el servidor contesta con el producto en JSON.
// NOTA: Content-Type dice al cliente cómo interpretar el cuerpo. En una API casi siempre es
//       application/json; charset=utf-8.
// ---------------------------------------------------------------------------------------------
titulo('La respuesta');
$producto = ['id' => 3, 'nombre' => 'Archos Clipper MP3 2GB negro', 'pvp' => 26.7];
$respuesta = Respuesta::json($producto);
ver('estado', $respuesta->estado);                           // 200
ver('Content-Type', $respuesta->cabecera('content-type'));   // "application/json; charset=utf-8"
ver('cuerpo', $respuesta->cuerpo);                           // "{"id":3,"nombre":"Archos Clipper MP3 2GB negro","pvp":26.7}"
verHttp('lo que viaja por la red', $respuesta);

// ---------------------------------------------------------------------------------------------
// Enviar la respuesta desde PHP — http_response_code, header y echo (en ese orden)
// ENLACE: https://www.php.net/manual/es/function.http-response-code.php
// ENLACE: https://www.php.net/manual/es/function.header.php
// ENUNCIADO EJEMPLO: el script de la API, en Apache, devuelve el producto.
// NOTA: el código y las cabeceras se envían ANTES que el cuerpo: después del primer echo ya no se
//       pueden cambiar ("headers already sent"). En la terminal no hay cabeceras: por eso los ejemplos
//       usan Api\Respuesta y su método enviar() solo se llama en la API de verdad (32-api-tienda).
//       En 03-http-en-php se ve todo esto con un servidor de verdad.
// ---------------------------------------------------------------------------------------------
titulo('Enviar desde PHP');
$codigoPhp = <<<'PHP'
    http_response_code(200);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($producto, JSON_UNESCAPED_UNICODE);
    PHP;
ver('en un servidor web', $codigoPhp);                      // (ver salida)
ver('¿dónde se ejecuta este fichero?', PHP_SAPI);            // "cli"

// ---------------------------------------------------------------------------------------------
// Los métodos (verbos) — Qué se quiere hacer con el recurso
// ENLACE: https://developer.mozilla.org/es/docs/Web/HTTP/Methods
// ENUNCIADO EJEMPLO: la gestión de la tienda lee, crea, cambia y borra productos.
// NOTA: SEGURO = no cambia nada en el servidor (se puede repetir, precargar, guardar en caché).
//       IDEMPOTENTE = repetirlo 1 o 10 veces deja el servidor IGUAL (se puede reintentar si falla la red).
//       POST no es ni lo uno ni lo otro: dos POST pueden crear dos pedidos.
// ---------------------------------------------------------------------------------------------
titulo('Métodos');
$metodos = [
    //         seguro, idempotente, uso típico
    'GET'     => [true,  true,  'leer un recurso o una colección'],
    'HEAD'    => [true,  true,  'como GET pero solo las cabeceras'],
    'OPTIONS' => [true,  true,  'qué métodos admite (y CORS)'],
    'POST'    => [false, false, 'crear dentro de una colección o ejecutar una acción'],
    'PUT'     => [false, true,  'sustituir el recurso entero'],
    'PATCH'   => [false, false, 'cambiar algunos campos'],
    'DELETE'  => [false, true,  'borrar'],
];
$reintentables = array_keys(array_filter($metodos, fn(array $m) => $m[1]));
ver('se pueden reintentar sin miedo', $reintentables);       // ['GET', 'HEAD', 'OPTIONS', 'PUT', 'DELETE']
$seguros = array_keys(array_filter($metodos, fn(array $m) => $m[0]));
ver('no cambian nada', $seguros);                            // ['GET', 'HEAD', 'OPTIONS']

// ---------------------------------------------------------------------------------------------
// Los códigos de estado — El resultado en un número de tres cifras
// ENLACE: https://developer.mozilla.org/es/docs/Web/HTTP/Status
// ENUNCIADO EJEMPLO: la app decide qué mostrar según el código, sin leer el cuerpo.
// NOTA: la primera cifra es la familia: 2xx bien, 3xx mira en otro sitio, 4xx el cliente se ha
//       equivocado (no reintentes igual), 5xx el servidor ha fallado (quizá reintentar más tarde).
// ---------------------------------------------------------------------------------------------
titulo('Códigos de estado');
function familia(int $codigo): string
{
    return match (intdiv($codigo, 100)) {
        1 => 'informativa',
        2 => 'éxito',
        3 => 'redirección',
        4 => 'error del cliente',
        5 => 'error del servidor',
        default => 'no válido',
    };
}
foreach ([200, 201, 204, 304, 400, 401, 403, 404, 405, 409, 412, 415, 422, 429, 500, 503] as $codigo) {
    echo rellenar("$codigo " . Respuesta::TEXTOS[$codigo], 30), familia($codigo), nl();
}
ver('familia(418)', familia(418));                           // "error del cliente"

// ---------------------------------------------------------------------------------------------
// Cabeceras más usadas en las APIs — Metadatos de la petición y de la respuesta
// ENLACE: https://developer.mozilla.org/es/docs/Web/HTTP/Headers
// ENUNCIADO EJEMPLO: el panel de gestión envía su token y el JSON de un producto nuevo.
// NOTA: los nombres de las cabeceras NO distinguen mayúsculas: Content-Type = content-type. Por eso
//       Api\Peticion las guarda en minúsculas.
// ---------------------------------------------------------------------------------------------
titulo('Cabeceras');
$crear = Peticion::de('POST', '/productos', [
    'Authorization' => 'Bearer eyJhbGciOiJIUzI1NiJ9.e30.x',   // quién soy (token)
    'Accept' => 'application/json',                           // qué formato quiero recibir
    'X-Request-Id' => 'tienda-7f3a9c21',                      // para seguir la petición en los registros
], ['nombre_corto' => 'RPI58GB', 'pvp' => 89.9]);            // cuerpo: Content-Type se añade solo
ver('Content-Type', $crear->cabecera('CONTENT-TYPE'));       // "application/json"
ver('Authorization', $crear->cabecera('authorization'));     // "Bearer eyJhbGciOiJIUzI1NiJ9.e30.x"
ver('cuerpo', $crear->cuerpo);                               // "{"nombre_corto":"RPI58GB","pvp":89.9}"
$creado = Respuesta::json(['id' => 27], 201)->con('Location', '/productos/27');
ver('Location de la respuesta', $creado->cabecera('location')); // "/productos/27"

// ---------------------------------------------------------------------------------------------
// Negociación de contenido — Accept con preferencias (q = calidad, de 0 a 1)
// ENLACE: https://developer.mozilla.org/es/docs/Web/HTTP/Content_negotiation
// ENUNCIADO EJEMPLO: la misma API sirve JSON a la app y XML a un programa antiguo de contabilidad
//                    (el XML es el formato de los servicios SOAP, que se ven en los apuntes).
// NOTA: si el servidor no puede dar ninguno de los formatos pedidos responde 406 Not Acceptable.
// ---------------------------------------------------------------------------------------------
titulo('Negociación de contenido');
/** Elige, de los formatos que sabe dar el servidor, el que el cliente prefiere (o null). */
function negociar(string $accept, array $disponibles): ?string
{
    $preferencias = [];
    foreach (preg_split('/\s*,\s*/', trim($accept)) as $orden => $parte) {
        $trozos = explode(';', $parte);
        $tipo = trim($trozos[0]);
        $calidad = 1.0;
        foreach (array_slice($trozos, 1) as $parametro) {
            if (preg_match('/^\s*q=([0-9.]+)\s*$/', $parametro, $m)) {
                $calidad = (float) $m[1];
            }
        }
        $preferencias[] = [$tipo, $calidad, $orden];
    }
    usort($preferencias, fn($a, $b) => [$b[1], $a[2]] <=> [$a[1], $b[2]]);   // más calidad primero; a igualdad, el orden
    foreach ($preferencias as [$tipo, $calidad]) {
        if ($calidad <= 0) {
            continue;
        }
        foreach ($disponibles as $disponible) {
            if ($tipo === $disponible || $tipo === '*/*' || $tipo === strtok($disponible, '/') . '/*') {
                return $disponible;
            }
        }
    }
    return null;
}
$formatos = ['application/json', 'application/xml'];
ver('JSON pedido', negociar('application/json', $formatos)); // "application/json"
ver('prefiere XML', negociar('application/json;q=0.5, application/xml', $formatos)); // "application/xml"
ver('cualquiera', negociar('*/*', $formatos));               // "application/json"
ver('solo CSV', negociar('text/csv', $formatos));            // NULL

// ---------------------------------------------------------------------------------------------
// Aplicación — Un "servidor" de una sola función: de la petición a la respuesta
// ENUNCIADO EJEMPLO: la primera versión de la API de BK Programación: solo GET /productos/{id}.
// NOTA: esto es TODA la idea de una API: mirar método y ruta, buscar los datos y elegir el código.
//       En 31-rest-primera-api está hecho con un servidor de verdad y en 33-rest-servidor, con un Router.
// ---------------------------------------------------------------------------------------------
titulo('Aplicación');
function atender(Peticion $peticion): Respuesta
{
    $catalogo = [1 => 'Nintendo 3DS negro', 2 => 'Acer AX3950 I5-650 4GB 1TB W7HP', 3 => 'Archos Clipper MP3 2GB negro'];
    if (!preg_match('#^/productos/(\d+)$#', $peticion->ruta, $m)) {
        return Respuesta::json(['error' => 'Ruta desconocida'], 404);
    }
    if ($peticion->metodo !== 'GET') {
        return Respuesta::json(['error' => 'Solo se admite GET'], 405)->con('Allow', 'GET');
    }
    $id = (int) $m[1];
    if (!isset($catalogo[$id])) {
        return Respuesta::json(['error' => "No existe el producto $id"], 404);
    }
    if (negociar($peticion->cabecera('Accept') ?? '*/*', ['application/json']) === null) {
        return Respuesta::json(['error' => 'Solo sé responder en JSON'], 406);
    }
    return Respuesta::json(['id' => $id, 'nombre' => $catalogo[$id]]);
}
ver('GET /productos/1', atender(Peticion::de('GET', '/productos/1'))->cuerpo); // "{"id":1,"nombre":"Nintendo 3DS negro"}"
ver('GET /productos/9', atender(Peticion::de('GET', '/productos/9'))->estado); // 404
ver('DELETE /productos/2', atender(Peticion::de('DELETE', '/productos/2'))->cabecera('Allow')); // "GET"
ver('Accept: text/html', atender(Peticion::de('GET', '/productos/2', ['Accept' => 'text/html']))->estado); // 406
ver('GET /clientes', atender(Peticion::de('GET', '/clientes'))->estado); // 404
