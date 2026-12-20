<?php
/*
 * 35-rest-cache/rest-cache.php
 *  RENDIMIENTO Y CONCURRENCIA: ETag, If-None-Match y 304, Cache-Control, Last-Modified, If-Match y 412
 *  (que nadie pise los cambios de otro) y compresión, con la API REST de la tienda.
 *  Clases y funciones: Tienda\ApiTienda (etag, condicional, guardarCambios), Api\Jwt, sha1, gzencode,
 *  gzdecode, DateTimeImmutable, DATE_RFC7231
 *  Ejecutar: php rest-cache.php (mejor con el depurador). Necesita la base de datos "proyecto"; los cambios
 *  se deshacen al terminar.
 *
 *  Cómo trabajar este fichero:
 *   1. Pon un punto de ruptura en la primera línea de código y ejecuta en modo depuración.
 *   2. Avanza con F10; F11 en pedir() para llegar a ApiTienda::condicional() y ApiTienda::guardarCambios().
 *   3. Los comentarios a la derecha indican el resultado esperado.
 */
require_once __DIR__ . '/../09-comun-api/utilidades.php';

use Api\Jwt;
use Tienda\ApiTienda;

$ahora = 1797325200;                                                  // 15/12/2026 10:00 (fijo)
[$api] = apiTiendaDePrueba('clave-de-prueba', $ahora);
$tokenAdmin = Jwt::crear(['sub' => 'admin', 'rol' => 'admin'], 'clave-de-prueba', 3600, $ahora);
$tokenGestor = Jwt::crear(['sub' => 'gestor', 'rol' => 'gestor'], 'clave-de-prueba', 3600, $ahora);

// ---------------------------------------------------------------------------------------------
// ETag — Una "huella" de la versión del recurso
// ENLACE: https://developer.mozilla.org/es/docs/Web/HTTP/Headers/ETag
// ENUNCIADO EJEMPLO: la ficha del producto 3 en la app de la tienda.
// NOTA: el ETag es un texto entre comillas que CAMBIA cuando cambia el recurso. Aquí es un trozo del sha1
//       del JSON (ApiTienda::etag); también se usa un número de versión o la fecha del último cambio.
//       W/"..." es un ETag "débil": equivalente pero no idéntico byte a byte.
// ---------------------------------------------------------------------------------------------
titulo('ETag');
$primera = pedir($api, 'GET', '/api/v1/productos/3');
$etiqueta = $primera->cabecera('ETag');
ver('ETag', $etiqueta);                                      // ""a08c2b79b2f6e07c""
$segunda = pedir($api, 'GET', '/api/v1/productos/3');
ver('¿mismo ETag si no cambia?', $segunda->cabecera('ETag') === $etiqueta); // true
ver('huella de otro contenido', ApiTienda::etag(['pvp' => 30.0])); // ""c7f93eacd6138106""

// ---------------------------------------------------------------------------------------------
// If-None-Match — "Dámelo solo si ha cambiado" (304 Not Modified)
// ENLACE: https://developer.mozilla.org/es/docs/Web/HTTP/Status/304
// ENUNCIADO EJEMPLO: la app refresca la ficha cada minuto.
// NOTA: el 304 no lleva cuerpo: el cliente usa la copia que ya tenía. El navegador lo hace solo con sus
//       peticiones; un cliente PHP lo tiene que programar (Api\ClienteRest lo hace: 37-rest-cliente-php).
// ---------------------------------------------------------------------------------------------
titulo('If-None-Match');
$condicional = pedir($api, 'GET', '/api/v1/productos/3', ['If-None-Match' => $etiqueta]);
ver('estado', $condicional->estado);                         // 304
ver('bytes del cuerpo: 200 / 304', [strlen($primera->cuerpo), strlen($condicional->cuerpo)]); // [576, 0]
$otraVersion = pedir($api, 'GET', '/api/v1/productos/3', ['If-None-Match' => '"una-version-antigua"']);
ver('con un ETag antiguo', $otraVersion->estado);            // 200
$familias = pedir($api, 'GET', '/api/v1/familias');
ver('las familias también', pedir($api, 'GET', '/api/v1/familias', ['If-None-Match' => $familias->cabecera('ETag')])->estado); // 304

// ---------------------------------------------------------------------------------------------
// Cache-Control — Cuánto tiempo y quién puede guardar la respuesta
// ENLACE: https://developer.mozilla.org/es/docs/Web/HTTP/Headers/Cache-Control
// ENUNCIADO EJEMPLO: las familias casi nunca cambian; el precio sí; el stock no es para cualquiera.
// NOTA: max-age=N = vale N segundos sin preguntar; no-cache = se puede guardar pero hay que revalidar
//       SIEMPRE (con el ETag); no-store = no guardar nunca (datos personales); private = solo el cliente,
//       no los proxys compartidos; public = cualquiera.
// ---------------------------------------------------------------------------------------------
titulo('Cache-Control');
/** "public, max-age=600" -> ['public' => true, 'max-age' => 600] */
function directivas(string $cacheControl): array
{
    $resultado = [];
    foreach (array_filter(array_map('trim', explode(',', $cacheControl))) as $parte) {
        [$nombre, $valor] = array_pad(explode('=', $parte, 2), 2, true);
        $resultado[strtolower($nombre)] = is_string($valor) && ctype_digit($valor) ? (int) $valor : $valor;
    }
    return $resultado;
}
/** ¿Puede el cliente usar su copia SIN preguntar al servidor? */
function sigueFresca(string $cacheControl, int $guardadaEn, int $ahora): bool
{
    $d = directivas($cacheControl);
    if (isset($d['no-store']) || isset($d['no-cache'])) {
        return false;
    }
    return isset($d['max-age']) && $ahora - $guardadaEn < $d['max-age'];
}
$stock = pedir($api, 'GET', '/api/v1/productos/3/stock', ['X-Api-Key' => 'almacen-c4e8a1f07d3b9265']);
ver('familias', $familias->cabecera('Cache-Control'));       // "public, max-age=600"
ver('producto', $primera->cabecera('Cache-Control'));        // "no-cache"
ver('stock', $stock->cabecera('Cache-Control'));             // "private, no-cache"
ver('directivas de las familias', directivas($familias->cabecera('Cache-Control'))); // (ver salida)
ver('familias a los 5 min', sigueFresca($familias->cabecera('Cache-Control'), $ahora, $ahora + 300)); // true
ver('familias a los 15 min', sigueFresca($familias->cabecera('Cache-Control'), $ahora, $ahora + 900)); // false
ver('producto al segundo', sigueFresca($primera->cabecera('Cache-Control'), $ahora, $ahora + 1)); // false
ver('datos de un cliente (no-store)', sigueFresca('private, no-store', $ahora, $ahora)); // false

// ---------------------------------------------------------------------------------------------
// Last-Modified e If-Modified-Since — La alternativa con fechas
// ENLACE: https://developer.mozilla.org/es/docs/Web/HTTP/Headers/Last-Modified
// ENUNCIADO EJEMPLO: la tarifa de precios se actualizó el 1 de diciembre; un programa antiguo pregunta por fecha.
// NOTA: la fecha va en formato HTTP (siempre GMT): DATE_RFC7231. Tiene resolución de segundos: dos cambios
//       en el mismo segundo no se distinguen. Por eso se prefiere ETag (y la tabla productos no guarda la
//       fecha de cambio: la API de la tienda solo usa ETag).
// ---------------------------------------------------------------------------------------------
titulo('Last-Modified');
$actualizada = new DateTimeImmutable('2026-12-01 09:30:00', new DateTimeZone('Europe/Madrid'));
$lastModified = $actualizada->setTimezone(new DateTimeZone('GMT'))->format(DATE_RFC7231);
ver('Last-Modified', $lastModified);                         // "Tue, 01 Dec 2026 08:30:00 GMT"
$ifModifiedSince = 'Wed, 02 Dec 2026 08:00:00 GMT';
ver('¿cambió después del 2 de diciembre?', $actualizada > new DateTimeImmutable($ifModifiedSince)); // false

// ---------------------------------------------------------------------------------------------
// If-Match — Evitar el "lost update" (412 Precondition Failed)
// ENLACE: https://developer.mozilla.org/es/docs/Web/HTTP/Status/412
// ENUNCIADO EJEMPLO: María (admin) baja el precio del producto 3 y Juan (gestor) cambia su nombre a la vez.
// NOTA: "control de concurrencia optimista": cada uno envía el ETag de la versión que leyó. El primero que
//       guarda gana; el segundo recibe 412 con el ETag actual y debe volver a leer.
// ---------------------------------------------------------------------------------------------
titulo('If-Match');
$leidoPorMaria = pedir($api, 'GET', '/api/v1/productos/3')->cabecera('ETag');
$leidoPorJuan = pedir($api, 'GET', '/api/v1/productos/3')->cabecera('ETag');
$cambioMaria = pedir($api, 'PATCH', '/api/v1/productos/3', ['Authorization' => "Bearer $tokenAdmin", 'If-Match' => $leidoPorMaria], ['pvp' => 24.9]);
ver('María guarda', $cambioMaria->estado);                   // 200
$cambioJuan = pedir($api, 'PATCH', '/api/v1/productos/3', ['Authorization' => "Bearer $tokenGestor", 'If-Match' => $leidoPorJuan], ['nombre' => 'Archos Clipper 2GB']);
ver('Juan guarda', $cambioJuan->estado);                     // 412
ver('detalle', $cambioJuan->datos()['detail']);              // "Otra persona lo modificó después de que lo leyeras: vuelve a pedirlo"
$releido = pedir($api, 'GET', '/api/v1/productos/3');                 // Juan vuelve a leer...
$reintento = pedir($api, 'PATCH', '/api/v1/productos/3', ['Authorization' => "Bearer $tokenGestor", 'If-Match' => $releido->cabecera('ETag')], ['nombre' => 'Archos Clipper 2GB']);
ver('Juan reintenta', $reintento->estado);                   // 200
ver('resultado', [$reintento->datos()['nombre'], $reintento->datos()['pvp']]); // ['Archos Clipper 2GB', 24.9]

// ---------------------------------------------------------------------------------------------
// Sin If-Match — El cambio de otro se pierde sin que nadie se entere
// ENUNCIADO EJEMPLO: lo mismo con un PUT sin condición sobre el producto 9.
// NOTA: el PUT de María sustituye el producto entero con lo que ella tenía en pantalla (el precio antiguo).
// ---------------------------------------------------------------------------------------------
titulo('Lost update');
$pantallaMaria = pedir($api, 'GET', '/api/v1/productos/9')->datos();  // 40 €
pedir($api, 'PATCH', '/api/v1/productos/9', ['Authorization' => "Bearer $tokenGestor"], ['pvp' => 35.0]);   // Juan lo baja a 35
$sinCondicion = array_intersect_key($pantallaMaria, array_flip(['nombre', 'nombre_corto', 'descripcion', 'pvp', 'familia']));
$sinCondicion['nombre'] = 'Kingston DataTraveler G3 32GB';            // María solo quería cambiar el nombre
$put = pedir($api, 'PUT', '/api/v1/productos/9', ['Authorization' => "Bearer $tokenAdmin"], $sinCondicion);
ver('PUT sin If-Match', $put->estado);                       // 200
ver('precio final', $put->datos()['pvp']);                   // 40.0  (¡la rebaja de Juan se ha perdido!)

// ---------------------------------------------------------------------------------------------
// Compresión — Accept-Encoding: gzip y Content-Encoding
// ENLACE: https://www.php.net/manual/es/function.gzencode.php
// ENUNCIADO EJEMPLO: el catálogo completo, con descripciones, por una red móvil lenta.
// NOTA: el cliente dice qué sabe descomprimir (Accept-Encoding: gzip, br) y el servidor comprime el cuerpo.
//       En PHP lo suele hacer Apache (mod_deflate) o zlib.output_compression. El JSON, con sus claves
//       repetidas, se comprime muy bien. (Open-Meteo lo hace: mira 01-open-meteo/2-curl.php.)
// ---------------------------------------------------------------------------------------------
titulo('Compresión');
$catalogo = pedir($api, 'GET', '/api/v1/productos?por_pagina=50&campos=id,nombre,nombre_corto,descripcion,pvp,familia')->cuerpo;
$comprimido = gzencode($catalogo, 6);
ver('bytes JSON / gzip', [strlen($catalogo), strlen($comprimido)]); // [18205, 7558]
ver('ahorro', round(100 - strlen($comprimido) * 100 / strlen($catalogo)) . ' %'); // "58 %"
ver('¿se recupera igual?', gzdecode($comprimido) === $catalogo); // true

// ---------------------------------------------------------------------------------------------
// Aplicación — Un cliente que refresca con caché condicional
// ENUNCIADO EJEMPLO: la pantalla del mostrador pide la ficha del producto 1 cada minuto durante 6 minutos;
//                    en el minuto 3 alguien cambia el precio.
// NOTA: solo se transfiere el cuerpo cuando hay cambios: 2 respuestas 200 y 4 respuestas 304.
// ---------------------------------------------------------------------------------------------
titulo('Aplicación');
$copia = null;
$bytes = 0;
$estados = [];
for ($minuto = 1; $minuto <= 6; $minuto++) {
    if ($minuto === 3) {
        pedir($api, 'PATCH', '/api/v1/productos/1', ['Authorization' => "Bearer $tokenGestor"], ['pvp' => 249.0]);
    }
    $cabeceras = $copia === null ? [] : ['If-None-Match' => $copia->cabecera('ETag')];
    $respuesta = pedir($api, 'GET', '/api/v1/productos/1', $cabeceras);
    $estados[] = $respuesta->estado;
    $bytes += strlen($respuesta->cuerpo);
    if ($respuesta->estado === 200) {
        $copia = $respuesta;                                          // guardamos la versión nueva
    }
}
ver('estados', $estados);                                    // [200, 304, 200, 304, 304, 304]
ver('bytes recibidos (sin caché serían 6 cuerpos)', $bytes); // 830
ver('precio que muestra', $copia->datos()['pvp']);           // 249.0
