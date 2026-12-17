<?php
/*
 * 30-rest-diseno/rest-diseno.php
 *  DISEÑAR UNA API REST: recursos y URIs, colección y elemento, idempotencia, PUT frente a PATCH, acciones
 *  como cambios de estado, enlaces (HATEOAS), sin estado, versiones y, al final, el diseño de la API REST de
 *  la tienda a partir de las operaciones de su servicio SOAP.
 *  Funciones: preg_match, str_contains, array_key_exists, json_encode, Api\Peticion::cabecera
 *  Ejecutar: php rest-diseno.php (mejor con el depurador). No usa la red ni la base de datos.
 *
 *  REST no es una librería ni un formato: es un ESTILO de diseño. La API se organiza en RECURSOS
 *  (productos, familias, reservas...), cada uno con su URL, y se usan los métodos de HTTP con su
 *  significado de verdad. Aquí se practican las decisiones de diseño: cómo nombrar las rutas, qué
 *  significa que una operación sea idempotente, PUT frente a PATCH, enlaces y versiones.
 *
 *  Cómo trabajar este fichero:
 *   1. Pon un punto de ruptura en la primera línea de código y ejecuta en modo depuración.
 *   2. Avanza con F10 y observa en el panel VARIABLES cómo cambian las variables; F11 para entrar
 *      en las funciones.
 *   3. Los comentarios a la derecha indican el resultado esperado.
 */
require_once __DIR__ . '/../09-comun-api/utilidades.php';

use Api\Peticion;

// ---------------------------------------------------------------------------------------------
// Recursos y URIs — Sustantivos en plural, jerarquía con /, el verbo lo pone HTTP
// ENLACE: https://developer.mozilla.org/es/docs/Glossary/REST
// ENUNCIADO EJEMPLO: Carlos ha propuesto unas rutas para la API de reservas y María las revisa.
// NOTA: /getPlatos, /borrarReserva.php?id=7 son RPC disfrazado: la acción va en el método
//       (GET /platos, DELETE /reservas/7). Las reglas de abajo son convenciones, no una ley, pero
//       hacen que cualquier programador adivine cómo funciona la API.
// ---------------------------------------------------------------------------------------------
titulo('Revisar URIs');
/** Devuelve la lista de problemas de diseño de una ruta (vacía si está bien). */
function revisarUri(string $uri): array
{
    $problemas = [];
    $ruta = parse_url($uri, PHP_URL_PATH) ?? '';
    $segmentos = array_values(array_filter(explode('/', $ruta), fn($s) => $s !== ''));
    foreach ($segmentos as $segmento) {
        if (preg_match('/^(get|crear|create|borrar|delete|update|actualizar|listar|nuevo)/i', $segmento)) {
            $problemas[] = "«{$segmento}» es un verbo: usa el método HTTP";
        }
        if (preg_match('/\.(php|asp|json)$/', $segmento)) {
            $problemas[] = "«{$segmento}» enseña la tecnología o el formato (usa Accept)";
        }
        if (preg_match('/[A-Z_]/', $segmento) && !ctype_digit($segmento)) {
            $problemas[] = "«{$segmento}»: mejor minúsculas y guiones (opiniones-destacadas)";
        }
    }
    if (str_ends_with($ruta, '/') && $ruta !== '/') {
        $problemas[] = 'barra final: /platos y /platos/ serían dos URLs distintas';
    }
    parse_str(parse_url($uri, PHP_URL_QUERY) ?? '', $consulta);
    if (isset($consulta['id'])) {
        $problemas[] = 'el id identifica el recurso: va en la ruta (/platos/7), no en ?id=7';
    }
    return $problemas;
}
ver('/platos', revisarUri('/platos'));                       // []
ver('/platos/7/opiniones', revisarUri('/platos/7/opiniones')); // []
ver('/getPlatos', revisarUri('/getPlatos'));                 // ['«getPlatos» es un verbo: usa el método HTTP', '«getPlatos»: mejor minúsculas y guiones (opiniones-destacadas)']
ver('/borrarReserva.php?id=7', revisarUri('/borrarReserva.php?id=7'));       // (ver salida)
ver('/Platos_Vegetarianos/', revisarUri('/Platos_Vegetarianos/'));           // (ver salida)

// ---------------------------------------------------------------------------------------------
// Colección y elemento — Las dos URLs de cada recurso y qué hace cada método
// ENLACE: https://learn.microsoft.com/es-es/azure/architecture/best-practices/api-design
// ENUNCIADO EJEMPLO: la tabla que BK Programación pone al principio de la documentación de la API.
// NOTA: POST va a la COLECCIÓN (el servidor elige el id y lo dice en Location); PUT, PATCH y DELETE
//       van al ELEMENTO. Un PUT a la colección (sustituir TODAS las reservas) casi nunca tiene sentido.
// ---------------------------------------------------------------------------------------------
titulo('Colección y elemento');
$tabla = [
    ['GET',    '/reservas',    '200 + lista (paginada)'],
    ['POST',   '/reservas',    '201 + Location: /reservas/{id}'],
    ['GET',    '/reservas/7',  '200 + la reserva   | 404'],
    ['PUT',    '/reservas/7',  '200 + la reserva   | 404 | 422'],
    ['PATCH',  '/reservas/7',  '200 + la reserva   | 404 | 422'],
    ['DELETE', '/reservas/7',  '204 sin cuerpo     | 404'],
];
foreach ($tabla as [$metodo, $uri, $respuestas]) {
    echo rellenar($metodo, 8), rellenar($uri, 14), $respuestas, nl();
}

// ---------------------------------------------------------------------------------------------
// Idempotencia en la práctica — ¿Qué pasa si la petición se repite?
// ENLACE: https://developer.mozilla.org/es/docs/Glossary/Idempotent
// ENUNCIADO EJEMPLO: la red del bar falla y la app reenvía la petición sin saber si llegó la primera.
// NOTA: PUT /reservas/7 con los mismos datos dos veces = el mismo resultado. POST /reservas dos veces
//       = DOS reservas. Por eso un cliente puede reintentar un PUT o un DELETE, pero no un POST (salvo
//       con una clave de idempotencia: 36-rest-seguridad).
// ---------------------------------------------------------------------------------------------
titulo('Idempotencia');
$reservas = [];                       // id => reserva (la "base de datos")
$siguienteId = 1;
$post = function (array $datos) use (&$reservas, &$siguienteId): int {
    $id = $siguienteId++;
    $reservas[$id] = $datos;
    return $id;
};
$put = function (int $id, array $datos) use (&$reservas): void {
    $reservas[$id] = $datos;          // sustituye entera: hacerlo dos veces deja lo mismo
};
$delete = function (int $id) use (&$reservas): int {
    if (!isset($reservas[$id])) {
        return 404;                   // la segunda vez ya no existe... pero el ESTADO del servidor es el mismo
    }
    unset($reservas[$id]);
    return 204;
};
$datos = ['nombre' => 'Uxía', 'personas' => 4, 'hora' => '21:30'];
$post($datos);
$post($datos);                        // la app reintenta...
ver('reservas tras 2 POST', count($reservas));               // 2
$put(1, ['nombre' => 'Uxía', 'personas' => 5, 'hora' => '21:30']);
$put(1, ['nombre' => 'Uxía', 'personas' => 5, 'hora' => '21:30']);
ver('reserva 1 tras 2 PUT', $reservas[1]['personas']);       // 5
ver('1.er DELETE /reservas/2', $delete(2));                  // 204
ver('2.º DELETE /reservas/2', $delete(2));                   // 404
ver('reservas que quedan', array_keys($reservas));           // [1]

// ---------------------------------------------------------------------------------------------
// PUT frente a PATCH — Sustituir el recurso entero o cambiar solo algunos campos
// ENLACE: https://www.rfc-editor.org/rfc/rfc7396 (JSON Merge Patch)
// ENUNCIADO EJEMPLO: la cocina solo quiere cambiar el precio del pulpo.
// NOTA: con PUT, lo que no envías DESAPARECE (o vuelve a su valor por defecto). Con PATCH en formato
//       JSON Merge Patch (Content-Type: application/merge-patch+json) envías solo lo que cambia y un
//       null BORRA el campo.
// ---------------------------------------------------------------------------------------------
titulo('PUT y PATCH');
/** JSON Merge Patch (RFC 7396): aplica $parche sobre $original. */
function fusionar(array $original, array $parche): array
{
    foreach ($parche as $clave => $valor) {
        if ($valor === null) {
            unset($original[$clave]);                                  // null = quitar el campo
        } elseif (is_array($valor) && !array_is_list($valor) && is_array($original[$clave] ?? null)) {
            $original[$clave] = fusionar($original[$clave], $valor);   // objetos: se fusionan por dentro
        } else {
            $original[$clave] = $valor;                                // el resto (también las listas) se sustituye
        }
    }
    return $original;
}
$pulpo = ['nombre' => 'Pulpo á feira', 'precio' => 14.5, 'alergenos' => ['moluscos'], 'notas' => ['cocina' => 'cachelos', 'sala' => 'para compartir']];
$conPut = ['precio' => 15.0];                                          // ¡PUT con un solo campo!
ver('PUT {precio}', $conPut);                                // (ver salida)
$conPatch = fusionar($pulpo, ['precio' => 15.0]);
ver('PATCH {precio}: nombre', $conPatch['nombre']);          // "Pulpo á feira"
ver('PATCH {precio}: precio', $conPatch['precio']);          // 15.0
$sinNotas = fusionar($pulpo, ['notas' => ['sala' => null]]);
ver('PATCH {notas: {sala: null}}', $sinNotas['notas']);      // (ver salida)
$sinAlergenos = fusionar($pulpo, ['alergenos' => []]);
ver('PATCH {alergenos: []}', $sinAlergenos['alergenos']);    // []

// ---------------------------------------------------------------------------------------------
// REST no es solo CRUD — Las acciones también se modelan como recursos o como cambios de estado
// ENLACE: https://restfulapi.net/resource-naming/
// ENUNCIADO EJEMPLO: confirmar y cancelar reservas.
// NOTA: en vez de POST /confirmarReserva?id=7 hay dos diseños REST habituales:
//       PATCH /reservas/7 {"estado": "confirmada"}   o   POST /reservas/7/confirmacion
//       Ambos dejan claro QUÉ recurso cambia y con qué método.
// ---------------------------------------------------------------------------------------------
titulo('Acciones como recursos');
$transiciones = ['pendiente' => ['confirmada', 'cancelada'], 'confirmada' => ['cancelada'], 'cancelada' => []];
function cambiarEstado(array $reserva, string $nuevo, array $transiciones): array
{
    if (!in_array($nuevo, $transiciones[$reserva['estado']], true)) {
        return ['estado' => 409, 'error' => "Una reserva {$reserva['estado']} no puede pasar a $nuevo"];
    }
    return ['estado' => 200, 'reserva' => ['estado' => $nuevo] + $reserva];
}
$reserva = ['id' => 7, 'nombre' => 'Brais', 'estado' => 'pendiente'];
$paso1 = cambiarEstado($reserva, 'confirmada', $transiciones);
ver('pendiente -> confirmada', $paso1['estado']);            // 200
$paso2 = cambiarEstado($paso1['reserva'], 'pendiente', $transiciones);
ver('confirmada -> pendiente', $paso2);                                // (ver salida)

// ---------------------------------------------------------------------------------------------
// Hipermedia (HATEOAS) — La respuesta dice qué se puede hacer después
// ENLACE: https://en.wikipedia.org/wiki/HATEOAS
// ENUNCIADO EJEMPLO: la app solo enseña el botón "Confirmar" si la API ofrece ese enlace.
// NOTA: el cliente no tiene que saber las reglas de negocio: sigue los enlaces que le dan. Es el
//       "nivel 3" del modelo de madurez de Richardson; muchas APIs se quedan en el 2 (recursos + verbos).
// ---------------------------------------------------------------------------------------------
titulo('Enlaces');
function conEnlaces(array $reserva, array $transiciones): array
{
    $url = "/reservas/{$reserva['id']}";
    $enlaces = ['self' => ['href' => $url, 'method' => 'GET']];
    foreach ($transiciones[$reserva['estado']] as $posible) {
        $enlaces[$posible] = ['href' => $url, 'method' => 'PATCH', 'body' => ['estado' => $posible]];
    }
    return $reserva + ['_links' => $enlaces];
}
$pendiente = conEnlaces($reserva, $transiciones);
ver('acciones de una pendiente', array_keys($pendiente['_links'])); // ['self', 'confirmada', 'cancelada']
$cancelada = conEnlaces(['estado' => 'cancelada'] + $reserva, $transiciones);
ver('acciones de una cancelada', array_keys($cancelada['_links'])); // ['self']

// ---------------------------------------------------------------------------------------------
// Sin estado (stateless) — Cada petición lleva todo lo necesario
// ENLACE: https://developer.mozilla.org/es/docs/Web/HTTP/Session
// ENUNCIADO EJEMPLO: la API corre en dos servidores detrás de un balanceador de carga.
// NOTA: en una web con sesiones, el servidor "recuerda" al usuario ($_SESSION). En una API REST la
//       petición trae su token: da igual qué servidor la atienda. El ESTADO DE LOS RECURSOS (la base de
//       datos) sí existe; lo que no se guarda es el estado de la conversación con cada cliente.
// ---------------------------------------------------------------------------------------------
titulo('Sin estado');
$peticiones = [
    Peticion::de('GET', '/reservas', ['Authorization' => 'Bearer token-de-maria']),
    Peticion::de('GET', '/reservas?pagina=2', ['Authorization' => 'Bearer token-de-maria']),
];
foreach ($peticiones as $i => $p) {
    $servidor = $i % 2 === 0 ? 'servidor A' : 'servidor B';            // el balanceador las reparte
    echo "$servidor atiende {$p->metodo} {$p->ruta}" . ($p->consulta ? '?' . http_build_query($p->consulta) : '')
        . ' de ' . substr($p->cabecera('Authorization'), 7), nl();
}

// ---------------------------------------------------------------------------------------------
// Versionado — Cambiar la API sin romper a los clientes que ya existen
// ENLACE: https://learn.microsoft.com/es-es/azure/architecture/best-practices/api-design#versioning-a-restful-web-api
// ENUNCIADO EJEMPLO: la versión 2 de la API devuelve el precio como objeto {importe, moneda}.
// NOTA: las formas habituales: en la ruta (/v1/platos, la más simple y visible), en una cabecera
//       (Accept: application/vnd.baio.v2+json) o en la consulta (?version=2). Añadir campos NO rompe a
//       nadie; quitar o cambiar el tipo de un campo SÍ: eso pide versión nueva.
// ---------------------------------------------------------------------------------------------
titulo('Versionado');
function versionPedida(Peticion $peticion): int
{
    if (preg_match('#^/v(\d+)/#', $peticion->ruta, $m)) {
        return (int) $m[1];
    }
    if (preg_match('#application/vnd\.baio\.v(\d+)\+json#', $peticion->cabecera('Accept') ?? '', $m)) {
        return (int) $m[1];
    }
    return 1;                                                           // sin indicar: la más antigua
}
ver('/v2/platos', versionPedida(Peticion::de('GET', '/v2/platos'))); // 2
ver('Accept vnd v2', versionPedida(Peticion::de('GET', '/platos', ['Accept' => 'application/vnd.baio.v2+json']))); // 2
ver('sin indicar', versionPedida(Peticion::de('GET', '/platos'))); // 1

// ---------------------------------------------------------------------------------------------
// Aplicación — De las operaciones del servicio SOAP de la tienda a recursos REST
// ENUNCIADO EJEMPLO: BK Programación ofrece lo mismo que el servicio SOAP de la tienda (getPVP, getStock,
//                    getFamilias, getProductosFamilia), pero como API REST.
// NOTA: SOAP piensa en OPERACIONES (verbos: "obtén el PVP") y todo viaja en un POST a la misma URL. REST
//       piensa en RECURSOS (sustantivos: el producto 3) y la operación la dice el método HTTP. El PVP no es
//       un recurso aparte: es un campo del producto (y con ?campos=pvp se puede pedir solo ese).
//       Antes de programar se escribe esta tabla y después el documento OpenAPI (32-api-tienda/public/openapi.yaml).
// ---------------------------------------------------------------------------------------------
titulo('Aplicación');
$soapARest = [
    'getFamilias()' => 'GET /api/v1/familias',
    'getProductosFamilia($codF)' => 'GET /api/v1/familias/{cod}/productos',
    'getPVP($codP)' => 'GET /api/v1/productos/{id}            (campo "pvp")',
    'getStock($codP, $codT)' => 'GET /api/v1/productos/{id}/stock/{tienda}',
];
foreach ($soapARest as $operacion => $recurso) {
    echo rellenar($operacion, 30), '-> ', $recurso, nl();
}
$diseno = [
    'GET /api/v1/productos?familia=CONSOL&orden=-pvp' => 'lista filtrada, ordenada y paginada',
    'POST /api/v1/productos' => 'crear (201 + Location; 422 datos mal; 409 nombre corto repetido)',
    'PUT /api/v1/productos/{id}' => 'sustituir entero (412 si otro lo cambió antes)',
    'PATCH /api/v1/productos/{id}' => 'cambiar el precio u otros campos',
    'DELETE /api/v1/productos/{id}' => 'borrar (204)',
    'GET /api/v1/productos/{id}/stock' => 'subrecurso: las unidades en cada tienda',
    'PUT /api/v1/productos/{id}/stock/{tienda}' => 'fijar las unidades de una tienda (idempotente)',
    'GET /api/v1/tiendas' => 'las tiendas',
];
foreach ($diseno as $ruta => $descripcion) {
    $problemas = revisarUri(explode(' ', $ruta)[1]);
    echo rellenar($ruta, 50), $descripcion, $problemas ? '  <- ' . implode('; ', $problemas) : '', nl();
}
ver('¿alguna ruta mal?', array_merge(...array_map(fn($r) => revisarUri(explode(' ', $r)[1]), array_keys($diseno)))); // []
