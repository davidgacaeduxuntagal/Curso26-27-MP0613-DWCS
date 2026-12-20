<?php
/*
 * 03-http-en-php/cliente-eco.php
 *  HTTP DE VERDAD DESDE PHP: un cliente con cURL hace una petición de cada tipo (GET, POST con formulario,
 *  POST con JSON, PUT, DELETE, HEAD) al servidor eco.php, que contesta contando lo que PHP ha recibido.
 *  Así se ve en qué variable llega cada cosa al servidor ($_GET, $_POST, php://input, $_SERVER) y cómo lee
 *  el cliente el código de estado y las cabeceras de la respuesta.
 *  Clases y funciones: curl_init, curl_setopt_array, curl_exec, curl_getinfo, curl_error, servidorLocal
 *
 *  Ejecutar: php cliente-eco.php     (arranca eco.php en segundo plano con "php -S" y lo para al terminar;
 *  "php -S" atiende una sola petición cada vez, por eso el servidor y el cliente van en procesos distintos).
 *  No usa Internet.
 */
require_once __DIR__ . '/../09-comun-api/utilidades.php';

$servidor = servidorLocal(__DIR__, 'eco.php');                  // http://127.0.0.1:PUERTO

/**
 * Envía una petición y devuelve [código, cabeceras (nombre en minúsculas => valor), cuerpo].
 * $cuerpo: un array se envía como formulario (application/x-www-form-urlencoded); un string, tal cual.
 */
function enviar(string $metodo, string $url, array $cabeceras = [], string|array|null $cuerpo = null, int $tiempoMaximo = 5): array
{
    $recibidas = [];
    $curl = curl_init($url);
    curl_setopt_array($curl, [
        CURLOPT_CUSTOMREQUEST => $metodo,                       // GET, POST, PUT, PATCH, DELETE...
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HTTPHEADER => $cabeceras,                       // ['Nombre: valor', ...]
        CURLOPT_NOBODY => $metodo === 'HEAD',                   // HEAD: no esperar cuerpo
        CURLOPT_TIMEOUT => $tiempoMaximo,
        CURLOPT_HEADERFUNCTION => function ($curl, string $linea) use (&$recibidas): int {
            if (str_contains($linea, ':')) {
                [$nombre, $valor] = explode(':', $linea, 2);
                $recibidas[strtolower(trim($nombre))] = trim($valor);
            }
            return strlen($linea);
        },
    ]);
    if ($cuerpo !== null) {
        curl_setopt($curl, CURLOPT_POSTFIELDS, is_array($cuerpo) ? http_build_query($cuerpo) : $cuerpo);
    }
    $respuesta = curl_exec($curl);
    if ($respuesta === false) {
        return [0, [], curl_error($curl)];                     // 0 = no hubo respuesta
    }
    return [curl_getinfo($curl, CURLINFO_RESPONSE_CODE), $recibidas, $respuesta];
}

// ---------------------------------------------------------------------------------------------
// GET con parámetros — Leer un recurso: los datos van en la URL
// ENLACE: https://www.php.net/manual/es/reserved.variables.get.php
// ENUNCIADO EJEMPLO: pedir el precio del producto 3.
// NOTA: un GET no lleva cuerpo. Los parámetros de la consulta llegan en $_GET (con cualquier método).
// ---------------------------------------------------------------------------------------------
titulo('GET');
[$estado, $cabeceras, $cuerpo] = enviar('GET', "$servidor/productos/3?campos=pvp", ['Accept: application/json']);
$eco = json_decode($cuerpo, true);
ver('estado', $estado);                                      // 200
ver('Content-Type de la respuesta', $cabeceras['content-type']); // "application/json; charset=utf-8"
ver('el servidor vio: método y ruta', [$eco['metodo'], $eco['ruta']]); // ['GET', '/productos/3']
ver('$_GET', $eco['$_GET']);                                 // (ver salida)
ver('cabecera Accept', $eco['cabeceras']['Accept']);         // "application/json"

// ---------------------------------------------------------------------------------------------
// POST con un formulario — Lo que envía un <form method="post">
// ENLACE: https://www.php.net/manual/es/reserved.variables.post.php
// ENUNCIADO EJEMPLO: el formulario de alta de un producto.
// NOTA: con Content-Type application/x-www-form-urlencoded PHP rellena $_POST.
// ---------------------------------------------------------------------------------------------
titulo('POST con formulario');
[, , $cuerpo] = enviar('POST', "$servidor/productos", [], ['nombre_corto' => 'RPI58GB', 'pvp' => '89.90']);
$eco = json_decode($cuerpo, true);
ver('Content-Type enviado', $eco['Content-Type']);           // "application/x-www-form-urlencoded"
ver('$_POST', $eco['$_POST']);                               // (ver salida)
ver('php://input', $eco['php://input']);                     // "nombre_corto=RPI58GB&pvp=89.90"

// ---------------------------------------------------------------------------------------------
// POST con JSON — Lo que envía un cliente de una API
// ENLACE: https://www.php.net/manual/es/wrappers.php.php
// ENUNCIADO EJEMPLO: la app crea el producto enviando un JSON.
// NOTA: ¡$_POST está VACÍO! PHP solo lo rellena con formularios. El JSON se lee "en bruto" con
//       file_get_contents('php://input') y se decodifica con json_decode. Fíjate también en los TIPOS: en
//       el formulario todo es texto ("89.90"); en JSON, 89.9 es un número.
// ---------------------------------------------------------------------------------------------
titulo('POST con JSON');
$json = json_encode(['nombre_corto' => 'RPI58GB', 'pvp' => 89.9]);
[, , $cuerpo] = enviar('POST', "$servidor/productos", ['Content-Type: application/json'], $json);
$eco = json_decode($cuerpo, true);
ver('$_POST', $eco['$_POST']);                               // []
ver('php://input', $eco['php://input']);                     // "{"nombre_corto":"RPI58GB","pvp":89.9}"
ver('json_decode', $eco['json']);                            // (ver salida)

// ---------------------------------------------------------------------------------------------
// PUT y DELETE — Sustituir y borrar un recurso
// ENLACE: https://developer.mozilla.org/es/docs/Web/HTTP/Methods/PUT
// ENUNCIADO EJEMPLO: cambiar el producto 3 entero y borrarlo.
// NOTA: no existen $_PUT ni $_DELETE: el método está en $_SERVER['REQUEST_METHOD'] y el cuerpo, en
//       php://input. Un formulario HTML solo sabe hacer GET y POST; PUT, PATCH y DELETE los usan los
//       clientes de APIs (cURL, fetch...).
// ---------------------------------------------------------------------------------------------
titulo('PUT y DELETE');
[, , $cuerpo] = enviar('PUT', "$servidor/productos/3", ['Content-Type: application/json'], '{"pvp": 25}');
$eco = json_decode($cuerpo, true);
ver('PUT: método y json', [$eco['metodo'], $eco['json']]);   // (ver salida)
[, , $cuerpo] = enviar('DELETE', "$servidor/productos/3");
ver('DELETE: método y cuerpo', [json_decode($cuerpo, true)['metodo'], json_decode($cuerpo, true)['php://input']]); // ['DELETE', '']

// ---------------------------------------------------------------------------------------------
// HEAD — Las cabeceras de un GET, sin el cuerpo
// ENLACE: https://developer.mozilla.org/es/docs/Web/HTTP/Methods/HEAD
// ENUNCIADO EJEMPLO: ¿cuánto ocupa la respuesta antes de descargarla?
// NOTA: el servidor ejecuta el mismo script, pero el cuerpo no viaja.
// ---------------------------------------------------------------------------------------------
titulo('HEAD');
[$estado, $cabeceras, $cuerpo] = enviar('HEAD', "$servidor/productos/3");
ver('estado, X-Eco y cuerpo', [$estado, $cabeceras['x-eco'], $cuerpo]); // [200, 'si', '']

// ---------------------------------------------------------------------------------------------
// Códigos de estado — El cliente decide por el número, no por el texto
// ENLACE: https://developer.mozilla.org/es/docs/Web/HTTP/Status
// ENUNCIADO EJEMPLO: las respuestas que dará la API de la tienda al crear, borrar o no encontrar.
// NOTA: un 404 o un 500 NO son un fallo para cURL: curl_exec devuelve el cuerpo y el código se lee con
//       curl_getinfo(CURLINFO_RESPONSE_CODE). En el servidor el código se pone con http_response_code().
// ---------------------------------------------------------------------------------------------
titulo('Códigos de estado');
[$estado, $cabeceras] = enviar('POST', "$servidor/estado/201");
ver('201: Location', [$estado, $cabeceras['location']]);     // [201, '/productos/27']
[$estado, , $cuerpo] = enviar('DELETE', "$servidor/estado/204");
ver('204: cuerpo', [$estado, $cuerpo]);                      // [204, '']
ver('404', enviar('GET', "$servidor/estado/404")[0]);        // 404
ver('500', enviar('GET', "$servidor/estado/500")[0]);        // 500

// ---------------------------------------------------------------------------------------------
// Tiempo máximo — Un cliente no debe esperar para siempre
// ENLACE: https://www.php.net/manual/es/function.curl-setopt.php (CURLOPT_TIMEOUT)
// ENUNCIADO EJEMPLO: la API tarda 3 segundos y el cliente solo espera 1.
// NOTA: sin respuesta no hay código de estado: curl_exec devuelve false y curl_error explica por qué.
// ---------------------------------------------------------------------------------------------
titulo('Tiempo máximo');
[$estado, , $error] = enviar('GET', "$servidor/lento", [], null, 1);
ver('estado', $estado);                                      // 0
ver('error de cURL', str_contains($error, 'timed out'));     // true

// ---------------------------------------------------------------------------------------------
// Aplicación — La conversación completa, como "curl -i"
// ENUNCIADO EJEMPLO: ver la respuesta tal como llega por la red.
// NOTA: con CURLOPT_HEADER, cURL devuelve las cabeceras delante del cuerpo (separadas por una línea en
//       blanco). Las cabeceras Date y Host cambian en cada ejecución: aquí se quitan.
// ---------------------------------------------------------------------------------------------
titulo('Aplicación');
$curl = curl_init("$servidor/estado/404");
curl_setopt_array($curl, [CURLOPT_RETURNTRANSFER => true, CURLOPT_HEADER => true]);
$conversacion = preg_replace('/^(Date|Host): .*\r\n/mi', '', curl_exec($curl));
verHttp('respuesta', $conversacion);                                  // (ver salida)
