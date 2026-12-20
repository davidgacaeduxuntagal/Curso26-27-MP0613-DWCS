<?php
/*
 * 37-rest-cliente-php/rest-cliente.php
 *  CONSUMIR UNA API REST DESDE PHP (EL CLIENTE): cURL a mano y un cliente reutilizable (Api\ClienteRest)
 *  contra la API de la tienda funcionando DE VERDAD por HTTP: errores como excepciones con el "problema",
 *  clave de API, token, 201 y Location, PATCH con If-Match, PUT idempotente, caché con ETag, recorrer
 *  todas las páginas y reintentos con espera.
 *  Clases y funciones: curl_init, curl_setopt_array (CURLOPT_HEADERFUNCTION...), curl_getinfo,
 *  Api\ClienteRest (09-comun-api/src/Api), Api\ErrorApi, servidorLocal
 *
 *  Ejecutar: php rest-cliente.php. Arranca él solo la API (32-api-tienda/public/index.php) con "php -S" en
 *  segundo plano y la para al terminar. Necesita la base de datos "proyecto": el ejemplo crea un producto y
 *  cambia precios, pero al final lo deja todo como estaba. No usa Internet.
 *
 *  Cómo trabajar este fichero:
 *   1. Pon un punto de ruptura en la primera línea de código y ejecuta en modo depuración.
 *   2. Avanza con F10; F11 en los métodos de ClienteRest (enviar, unaVez, todos).
 *   3. Los comentarios a la derecha indican el resultado esperado.
 */
require_once __DIR__ . '/../09-comun-api/utilidades.php';

use Api\ClienteRest;
use Api\ErrorApi;

// La API real en segundo plano (php -S solo atiende una petición cada vez: cliente y API, procesos distintos)
$servidor = servidorLocal(__DIR__ . '/../32-api-tienda/public', 'index.php');
$base = "$servidor/api/v1";
const CLAVE_ALMACEN = 'almacen-c4e8a1f07d3b9265';                    // la clave de API del programa del almacén

// ---------------------------------------------------------------------------------------------
// cURL "a mano" — Una petición GET con cabeceras y la lectura de la respuesta
// ENLACE: https://www.php.net/manual/es/function.curl-setopt.php
// ENUNCIADO EJEMPLO: la web de una tienda asociada quiere mostrar las cámaras y sus precios.
// NOTA: CURLOPT_RETURNTRANSFER devuelve el cuerpo en lugar de imprimirlo; CURLOPT_HEADERFUNCTION recibe
//       cada línea de cabecera; un 404 NO es un error para cURL (curl_exec no devuelve false).
// ---------------------------------------------------------------------------------------------
titulo('cURL a mano');
$cabecerasRecibidas = [];
$curl = curl_init("$base/familias/CAMARA/productos?campos=nombre,pvp");
curl_setopt_array($curl, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_HTTPHEADER => ['Accept: application/json'],
    CURLOPT_TIMEOUT => 5,
    CURLOPT_HEADERFUNCTION => function ($curl, string $linea) use (&$cabecerasRecibidas): int {
        if (str_contains($linea, ':')) {
            [$nombre, $valor] = explode(':', $linea, 2);
            $cabecerasRecibidas[strtolower(trim($nombre))] = trim($valor);
        }
        return strlen($linea);                                       // obligatorio: los bytes leídos
    },
]);
$cuerpo = curl_exec($curl);
if ($cuerpo === false) {
    exit('No se ha podido arrancar la API: ' . curl_error($curl) . nl());
}
ver('código', curl_getinfo($curl, CURLINFO_RESPONSE_CODE));  // 200
ver('content-type', $cabecerasRecibidas['content-type']);    // "application/json; charset=utf-8"
ver('x-total-count', $cabecerasRecibidas['x-total-count']);  // "3"
ver('cámaras', json_decode($cuerpo, true)['datos']);                  // (ver salida)

// ---------------------------------------------------------------------------------------------
// Un cliente reutilizable — Api\ClienteRest
// ENLACE: https://docs.guzzlephp.org/en/stable/ (la librería de cliente HTTP más usada en PHP)
// ENUNCIADO EJEMPLO: el programa del almacén habla con la API todo el rato.
// NOTA: en lugar de repetir cURL en cada sitio, una clase con get/post/put/patch/delete que pone las
//       cabeceras, codifica el JSON y devuelve un objeto Api\Respuesta (el mismo que usa el servidor). En
//       proyectos reales: Guzzle o el cliente HTTP de Symfony.
// ---------------------------------------------------------------------------------------------
titulo('ClienteRest');
$api = new ClienteRest($base, reintentos: 2, esperaInicial: 0.2, tiempoMaximo: 5);
$consola = $api->get('/productos/1');
ver('estado', $consola->estado);                             // 200
ver('nombre y pvp (getPVP)', [$consola->datos()['nombre'], $consola->datos()['pvp']]); // ['Nintendo 3DS negro', 270.0]
ver('enlace a su stock', $consola->datos()['_links']['stock']['href']); // "/api/v1/productos/1/stock"
$stock = $api->enviar('GET', '/productos/1/stock', null, ['X-Api-Key' => CLAVE_ALMACEN])->datos();
ver('stock con la clave de API', array_map(fn($t) => "{$t['nombre']}: {$t['unidades']}", $stock['tiendas'])); // ['CENTRAL: 2', 'SUCURSAL1: 1', 'SUCURSAL2: 0']

// ---------------------------------------------------------------------------------------------
// Errores — De un código 4xx/5xx a una excepción con el "problema"
// ENLACE: https://www.rfc-editor.org/rfc/rfc9457
// ENUNCIADO EJEMPLO: el almacén pide un producto borrado, mira un stock sin clave y la API se cae.
// NOTA: la aplicación decide según el código: 404 -> "ya no existe"; 422 -> marcar los campos; 401 ->
//       volver a iniciar sesión; 0 (sin respuesta) -> "servicio no disponible". El cliente NO debe enseñar
//       al usuario el texto técnico de cURL.
// ---------------------------------------------------------------------------------------------
titulo('Errores');
try {
    $api->get('/productos/999');
} catch (ErrorApi $e) {
    ver('404', [$e->estado, $e->getMessage()]);              // [404, 'No existe el producto 999']
}
try {
    $api->get('/productos/1/stock');                                  // sin clave ni token
} catch (ErrorApi $e) {
    ver('sin credenciales', [$e->estado, $e->respuesta->cabecera('WWW-Authenticate')]); // [401, 'Bearer realm="tienda"']
}
$caida = new ClienteRest('http://127.0.0.1:' . puertoLibre() . '/api/v1', reintentos: 0, tiempoMaximo: 3);
try {
    $caida->get('/familias');
} catch (ErrorApi $e) {
    ver('API caída: estado', $e->estado);                    // 0
    ver('mensaje para el usuario', $e->estado === 0 ? 'El catálogo no está disponible ahora mismo' : $e->getMessage()); // "El catálogo no está disponible ahora mismo"
}

// ---------------------------------------------------------------------------------------------
// Autenticarse y crear — Token Bearer, 201 y la cabecera Location
// ENLACE: https://developer.mozilla.org/es/docs/Web/HTTP/Headers/Location
// ENUNCIADO EJEMPLO: María da de alta una Raspberry Pi desde el programa del almacén.
// NOTA: el token se pide una vez y se envía en todas las peticiones siguientes. Location dice dónde está
//       lo creado: el cliente no se inventa la URL.
// ---------------------------------------------------------------------------------------------
titulo('Crear');
$token = $api->post('/auth/token', ['usuario' => 'admin', 'clave' => 'secreto'])->datos()['access_token'];
$api->usarToken($token);
try {
    $api->post('/productos', ['nombre' => 'Raspberry Pi 5 8GB', 'nombre_corto' => 'rpi5', 'pvp' => '89,90', 'familia' => 'PLACAS']);
} catch (ErrorApi $e) {
    ver('422: campos', $e->errores());                               // (ver salida)
}
$creado = $api->post('/productos', ['nombre' => 'Raspberry Pi 5 8GB', 'nombre_corto' => 'RPI58GB', 'pvp' => 89.9, 'familia' => 'ORDENA']);
$donde = $creado->cabecera('Location');
ver('201 en', $donde);                                       // "/api/v1/productos/27" (o el siguiente número libre)
$ruta = str_replace('/api/v1', '', $donde);                           // las rutas de ClienteRest son relativas a $base
ver('releído desde Location', $api->get($ruta)->datos()['nombre']); // "Raspberry Pi 5 8GB"
try {
    $api->post('/productos', ['nombre' => 'Otra', 'nombre_corto' => 'RPI58GB', 'pvp' => 1, 'familia' => 'ORDENA']);
} catch (ErrorApi $e) {
    ver('otra vez el mismo nombre corto', [$e->estado, $e->problema['existente'] === $donde]); // [409, true]
}

// ---------------------------------------------------------------------------------------------
// Modificar con condición — PATCH + If-Match (y qué hacer con un 412); PUT del stock
// ENLACE: https://www.rfc-editor.org/rfc/rfc7396
// ENUNCIADO EJEMPLO: rebajar la Raspberry solo si nadie la ha cambiado desde que la leímos; poner 5 en la central.
// NOTA: patch() envía Content-Type: application/merge-patch+json. Ante un 412 lo correcto es volver a leer,
//       enseñar los cambios al usuario y que decida. El PUT del stock es idempotente: repetirlo da lo mismo
//       (la primera vez 201, porque crea la fila de stock; después, 200).
// ---------------------------------------------------------------------------------------------
titulo('PATCH con If-Match');
$leido = $api->get($ruta);
$rebajado = $api->patch($ruta, ['pvp' => 84.9], ['If-Match' => $leido->cabecera('ETag')]);
ver('precio nuevo', $rebajado->datos()['pvp']);              // 84.9
try {
    $api->patch($ruta, ['pvp' => 79.9], ['If-Match' => $leido->cabecera('ETag')]);   // ETag viejo
} catch (ErrorApi $e) {
    ver('con el ETag viejo', $e->estado);                    // 412
}
$primerPut = $api->put("$ruta/stock/1", ['unidades' => 5]);
$segundoPut = $api->put("$ruta/stock/1", ['unidades' => 5]);
ver('PUT del stock dos veces', [$primerPut->estado, $segundoPut->estado, $segundoPut->datos()['unidades']]); // [201, 200, 5]

// ---------------------------------------------------------------------------------------------
// Caché con ETag — If-None-Match automático y 304
// ENLACE: https://developer.mozilla.org/es/docs/Web/HTTP/Caching
// ENUNCIADO EJEMPLO: la pantalla del almacén refresca la ficha del producto 2.
// NOTA: ClienteRest guarda cada GET con ETag y la próxima vez envía If-None-Match: si recibe 304, devuelve
//       la copia guardada (el mismo objeto). Mira el registro: "-> 304".
// ---------------------------------------------------------------------------------------------
titulo('Caché');
$primera = $api->get('/productos/2');
$segunda = $api->get('/productos/2');
ver('¿la misma copia?', $primera === $segunda);              // true
ver('últimas peticiones', array_slice($api->registro, -2));  // ['GET /api/v1/productos/2 -> 200', 'GET /api/v1/productos/2 -> 304']

// ---------------------------------------------------------------------------------------------
// Todas las páginas — Un generador que sigue rel="next"
// ENLACE: https://www.php.net/manual/es/language.generators.overview.php
// ENUNCIADO EJEMPLO: exportar el catálogo entero a un CSV para la imprenta.
// NOTA: todos() pide la página siguiente SOLO cuando el foreach la necesita (yield). Si se corta el bucle
//       antes, no se piden las demás.
// ---------------------------------------------------------------------------------------------
titulo('Todas las páginas');
$antes = count($api->registro);
$csv = fopen('php://memory', 'w+');
foreach ($api->todos('/productos', ['por_pagina' => 10, 'campos' => 'nombre_corto,pvp']) as $producto) {
    fputcsv($csv, [$producto['nombre_corto'], number_format($producto['pvp'], 2, ',', '')], ';', '"', '');
}
ver('líneas del CSV', count(explode("\n", trim(stream_get_contents($csv, -1, 0))))); // 27
ver('peticiones', count($api->registro) - $antes);           // 3
$antes = count($api->registro);
foreach ($api->todos('/productos', ['por_pagina' => 5]) as $producto) {
    if ($producto['pvp'] > 400) {                                     // el primero de más de 400 €
        ver('primero de más de 400 €', $producto['nombre_corto']); // "ACERAX3950"
        break;
    }
}
ver('peticiones (se paró antes)', count($api->registro) - $antes); // 1

// ---------------------------------------------------------------------------------------------
// Reintentos con espera — 503/429 + Retry-After, solo en métodos idempotentes
// ENLACE: https://developer.mozilla.org/es/docs/Web/HTTP/Headers/Retry-After
// ENUNCIADO EJEMPLO: un servicio que a veces está saturado (inestable.php: falla 2 de cada 3 veces).
// NOTA: el cliente espera lo que dice Retry-After (o 0,2 s, 0,4 s, 0,8 s... "backoff exponencial") y vuelve
//       a probar. Un POST NO se reintenta solo: podría crear dos veces lo mismo.
// ---------------------------------------------------------------------------------------------
titulo('Reintentos');
$inestable = servidorLocal(__DIR__, 'inestable.php');
$cliente = new ClienteRest($inestable, reintentos: 3);
$cliente->get('/reiniciar');
$inicio = microtime(true);
$respuesta = $cliente->get('/estado');
ver('respuesta final', $respuesta->datos()['mensaje']);      // "Por fin, al intento 3"
ver('peticiones', $cliente->registro);                       // ['GET /reiniciar -> 200', 'GET /estado -> 503', 'GET /estado -> 503', 'GET /estado -> 200']
ver('ha esperado unos 2 s', round(microtime(true) - $inicio) >= 2); // true
$cliente->get('/reiniciar');
try {
    $cliente->post('/ventas', ['tienda' => 1]);
} catch (ErrorApi $e) {
    ver('POST: sin reintentos', [$e->estado, count($cliente->registro)]); // [503, 6]
}

// ---------------------------------------------------------------------------------------------
// Aplicación — Subir un 5 % las memorias flash, de una en una y sin pisar cambios ajenos
// ENUNCIADO EJEMPLO: en enero suben los precios de las memorias; después se deshace la subida.
// NOTA: lee la colección filtrada y, para cada producto, hace PATCH con If-Match; si alguno da 412, lo
//       vuelve a leer y lo intenta otra vez (una sola vez). Al final se deja todo como estaba: los precios
//       antiguos y sin la Raspberry Pi (DELETE -> 204).
// ---------------------------------------------------------------------------------------------
titulo('Aplicación');
$resumen = [];
$antiguos = [];
foreach ($api->todos('/familias/MEMFLA/productos') as $memoria) {
    $rutaMemoria = "/productos/{$memoria['id']}";
    for ($intento = 1; $intento <= 2; $intento++) {
        $actual = $api->get($rutaMemoria);
        $nuevo = round($actual->datos()['pvp'] * 1.05, 1);            // redondeado a 10 céntimos
        try {
            $api->patch($rutaMemoria, ['pvp' => $nuevo], ['If-Match' => $actual->cabecera('ETag')]);
            $antiguos[$rutaMemoria] = $actual->datos()['pvp'];
            $resumen[] = "{$memoria['nombre_corto']}: {$actual->datos()['pvp']} -> $nuevo";
            break;
        } catch (ErrorApi $e) {
            if ($e->estado !== 412) {
                throw $e;
            }
        }
    }
}
ver('cambios', $resumen);                                             // (ver salida)
foreach ($antiguos as $rutaMemoria => $pvp) {                         // deshacer: los precios de antes
    $api->patch($rutaMemoria, ['pvp' => $pvp]);
}
ver('borrar la Raspberry Pi', $api->delete($ruta)->estado);  // 204
ver('¿sigue?', (function () use ($api, $ruta) {
    try {
        return $api->get($ruta)->estado;
    } catch (ErrorApi $e) {
        return $e->estado;
    }
})());                                                       // 404
