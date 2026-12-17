<?php
/*
 * 40-rest-documentar-probar/rest-documentar-probar.php
 *  DOCUMENTAR, PROBAR Y DEPURAR LA API REST DE LA TIENDA: el documento OpenAPI (32-api-tienda/public/openapi.yaml),
 *  comparar código y documentación, pruebas de contrato (validar respuestas con el esquema), pruebas de humo,
 *  funcionales, negativas y de seguridad, fuzzing, tiempos y depurar con CURLOPT_VERBOSE y X-Request-Id.
 *  Clases y funciones: Symfony\Component\Yaml\Yaml::parseFile, hrtime, mt_srand, mt_rand,
 *  curl (CURLOPT_VERBOSE, CURLOPT_STDERR, CURLINFO_TOTAL_TIME), php://temp
 *  Ejecutar: php rest-documentar-probar.php. Necesita la base de datos "proyecto" (los cambios se deshacen al
 *  terminar); los dos últimos bloques arrancan la API con "php -S" en segundo plano. No usa Internet.
 *
 *  Una API sin documentación no la usa nadie, y una API sin pruebas se rompe en cuanto alguien la toca. La
 *  documentación estándar es un documento OpenAPI (antes "Swagger"): un YAML o JSON que describe rutas,
 *  parámetros, cuerpos y respuestas, y del que salen páginas como docs.html (Swagger UI), colecciones de
 *  Postman o clientes generados. Aquí se usa ese mismo documento para PROBAR que la API cumple lo que promete.
 *
 *  Cómo trabajar este fichero:
 *   1. Pon un punto de ruptura en la primera línea de código y ejecuta en modo depuración.
 *   2. Avanza con F10; F11 en validarEsquema() para ver cómo se recorre el esquema.
 *   3. Los comentarios a la derecha indican el resultado esperado.
 */
require_once __DIR__ . '/../09-comun-api/utilidades.php';

use Api\Jwt;
use Symfony\Component\Yaml\Yaml;

$ahora = 1797325200;
[$api] = apiTiendaDePrueba('clave-de-prueba', $ahora);
$admin = ['Authorization' => 'Bearer ' . Jwt::crear(['sub' => 'admin', 'rol' => 'admin'], 'clave-de-prueba', 3600, $ahora)];
$gestor = ['Authorization' => 'Bearer ' . Jwt::crear(['sub' => 'gestor', 'rol' => 'gestor'], 'clave-de-prueba', 3600, $ahora)];

// ---------------------------------------------------------------------------------------------
// El documento OpenAPI — La API descrita en YAML
// ENLACE: https://spec.openapis.org/oas/v3.0.3
// ENLACE: https://swagger.io/tools/swagger-ui/
// ENUNCIADO EJEMPLO: el programador de una tienda asociada quiere saber cómo usar nuestra API sin preguntarnos.
// NOTA: paths -> rutas; cada método con sus parameters, requestBody y responses; components/schemas define
//       los objetos (Producto, Problema...) que se reutilizan con "$ref". Ábrelo con docs.html (arranca la API:
//       php -S 127.0.0.1:8032 -t public public/index.php) para verlo como página interactiva. PHP no lee YAML
//       por sí mismo: se usa la librería symfony/yaml (instalada con Composer en 09-comun-api).
// ---------------------------------------------------------------------------------------------
titulo('OpenAPI');
$openapi = Yaml::parseFile(__DIR__ . '/../32-api-tienda/public/openapi.yaml');
ver('versión', $openapi['openapi']);                         // "3.0.3"
ver('título', $openapi['info']['title']);                    // "API REST de la tienda"
ver('servidor', $openapi['servers'][0]['url']);              // "http://127.0.0.1:8032/api/v1"
$operaciones = [];
foreach ($openapi['paths'] as $ruta => $metodos) {
    foreach ($metodos as $metodo => $operacion) {
        if ($metodo !== 'parameters') {
            $operaciones[] = strtoupper($metodo) . " $ruta";
        }
    }
}
ver('operaciones documentadas', count($operaciones));        // 15
ver('esquemas', array_keys($openapi['components']['schemas'])); // ['Enlace', 'Familia', 'Producto', 'ProductoNuevo', 'CambiosProducto', 'PaginaProductos', 'StockTienda', 'Stock', 'Tienda', 'Problema']

// ---------------------------------------------------------------------------------------------
// ¿Documentación y código dicen lo mismo? — Comparar las rutas
// ENUNCIADO EJEMPLO: Juan añadió una ruta al código y se olvidó de documentarla.
// NOTA: el patrón del router /productos/{id:\d+} se escribe /productos/{id} en OpenAPI, y el prefijo
//       /api/v1 está en "servers". Esta comprobación se puede poner en las pruebas automáticas para que no
//       vuelva a pasar. (GET / es el índice de la API: falta en openapi.yaml.)
// ---------------------------------------------------------------------------------------------
titulo('Código frente a documentación');
$enCodigo = array_map(fn(string $r) => str_replace('/api/v1/', '/', preg_replace('#\{(\w+):[^}]+\}#', '{$1}', $r)), $api->router()->rutas());
ver('en el código pero no documentadas', array_values(array_diff($enCodigo, $operaciones))); // ['GET /']
ver('documentadas pero no programadas', array_values(array_diff($operaciones, $enCodigo)));  // []

// ---------------------------------------------------------------------------------------------
// Validar una respuesta con su esquema — Pruebas de CONTRATO
// ENLACE: https://json-schema.org/understanding-json-schema/
// ENUNCIADO EJEMPLO: comprobar que GET /productos/{id} devuelve lo que promete el esquema Producto.
// NOTA: un validador mínimo (type, nullable, required, properties, additionalProperties, items, enum,
//       minimum, maximum, allOf, $ref). En un proyecto real: league/openapi-psr7-validator u opis/json-schema.
// ---------------------------------------------------------------------------------------------
titulo('Validar con el esquema');
function validarEsquema(mixed $valor, array $esquema, array $documento, string $donde = '$'): array
{
    if (isset($esquema['$ref'])) {                                    // "#/components/schemas/Producto"
        $destino = $documento;
        foreach (array_slice(explode('/', $esquema['$ref']), 1) as $parte) {
            $destino = $destino[$parte];
        }
        return validarEsquema($valor, $destino, $documento, $donde);
    }
    if (isset($esquema['allOf'])) {                                   // cumplir TODOS los esquemas de la lista
        return array_merge(...array_map(fn($s) => validarEsquema($valor, $s, $documento, $donde), $esquema['allOf']));
    }
    if ($valor === null && ($esquema['nullable'] ?? false)) {
        return [];
    }
    $errores = [];
    $tipo = $esquema['type'] ?? null;
    $tipoReal = match (true) {
        is_int($valor) => 'integer',
        is_float($valor) => 'number',
        is_string($valor) => 'string',
        is_bool($valor) => 'boolean',
        is_array($valor) && array_is_list($valor) && $valor !== [] => 'array',
        is_array($valor) => $tipo === 'array' ? 'array' : 'object',  // [] vale como lista o como objeto
        default => 'null',
    };
    $compatible = $tipo === null || $tipo === $tipoReal || ($tipo === 'number' && $tipoReal === 'integer');
    if (!$compatible) {
        return ["$donde: se esperaba $tipo y es $tipoReal"];
    }
    if (isset($esquema['enum']) && !in_array($valor, $esquema['enum'], true)) {
        $errores[] = "$donde: " . json_encode($valor, JSON_UNESCAPED_UNICODE) . ' no está en ' . implode('|', $esquema['enum']);
    }
    if (isset($esquema['minimum']) && is_numeric($valor) && $valor < $esquema['minimum']) {
        $errores[] = "$donde: menor que {$esquema['minimum']}";
    }
    if (isset($esquema['maximum']) && is_numeric($valor) && $valor > $esquema['maximum']) {
        $errores[] = "$donde: mayor que {$esquema['maximum']}";
    }
    if ($tipoReal === 'object') {
        foreach ($esquema['required'] ?? [] as $obligatorio) {
            if (!array_key_exists($obligatorio, $valor)) {
                $errores[] = "$donde.$obligatorio: falta";
            }
        }
        foreach ($valor as $campo => $dato) {
            $subesquema = $esquema['properties'][$campo] ?? $esquema['additionalProperties'] ?? null;
            if (is_array($subesquema)) {
                $errores = [...$errores, ...validarEsquema($dato, $subesquema, $documento, "$donde.$campo")];
            }
        }
    }
    if ($tipoReal === 'array' && isset($esquema['items'])) {
        foreach ($valor as $i => $elemento) {
            $errores = [...$errores, ...validarEsquema($elemento, $esquema['items'], $documento, "$donde" . "[$i]")];
        }
    }
    return $errores;
}
$esquemaProducto = ['$ref' => '#/components/schemas/Producto'];
$producto = pedir($api, 'GET', '/api/v1/productos/3')->datos();
ver('GET /productos/3 cumple el contrato', validarEsquema($producto, $esquemaProducto, $openapi)); // []
$roto = ['pvp' => '26,70', 'familia' => null] + $producto;            // como si la API fallara
ver('una respuesta que lo incumple', validarEsquema($roto, $esquemaProducto, $openapi)); // ['$.pvp: se esperaba number y es string', '$.familia: se esperaba string y es null']
$pagina = pedir($api, 'GET', '/api/v1/productos?por_pagina=50')->datos();
ver('la lista entera cumple', validarEsquema($pagina, ['$ref' => '#/components/schemas/PaginaProductos'], $openapi)); // []
$stock = pedir($api, 'GET', '/api/v1/productos/1/stock', $gestor)->datos();
ver('el stock cumple', validarEsquema($stock, ['$ref' => '#/components/schemas/Stock'], $openapi)); // []

// ---------------------------------------------------------------------------------------------
// Pruebas automáticas — Un mini "framework" de pruebas
// ENLACE: https://phpunit.de/ (lo que se usa en proyectos reales; también Pest)
// ENUNCIADO EJEMPLO: antes de cada cambio en la API, BK Programación ejecuta todas las pruebas.
// NOTA: cada prueba prepara, actúa y comprueba ("Arrange, Act, Assert"). Aquí todas comparten la misma
//       base de datos, dentro de una transacción que se deshace al final; en un proyecto real cada prueba
//       empieza con los mismos datos (una base de datos de pruebas que se recrea).
// ---------------------------------------------------------------------------------------------
titulo('Pruebas automáticas');
$resultados = [];
function prueba(string $tipo, string $nombre, callable $codigo, array &$resultados): void
{
    try {
        $codigo();
        $resultados[] = ['tipo' => $tipo, 'nombre' => $nombre, 'ok' => true, 'motivo' => ''];
    } catch (Throwable $e) {
        $resultados[] = ['tipo' => $tipo, 'nombre' => $nombre, 'ok' => false, 'motivo' => $e->getMessage()];
    }
}
function afirmar(bool $condicion, string $mensaje): void
{
    if (!$condicion) {
        throw new RuntimeException($mensaje);
    }
}
function esperarEstado(Api\Respuesta $respuesta, int $esperado): void
{
    afirmar($respuesta->estado === $esperado, "se esperaba $esperado y llegó {$respuesta->estado}");
}

// Humo: ¿responde lo básico?
foreach (['/', '/familias', '/familias/TV', '/familias/TV/productos', '/productos', '/productos/1', '/tiendas', '/tiendas/1'] as $ruta) {
    prueba('humo', "GET $ruta", fn() => esperarEstado(pedir($api, 'GET', "/api/v1$ruta"), 200), $resultados);
}
// Funcional: un recorrido completo crear -> leer -> modificar -> stock -> borrar
prueba('funcional', 'ciclo de vida de un producto', function () use ($api, $admin, $openapi) {
    $creado = pedir($api, 'POST', '/api/v1/productos', $admin, ['nombre' => 'Raspberry Pi 5 8GB', 'nombre_corto' => 'RPI58GB', 'pvp' => 89.9, 'familia' => 'ORDENA']);
    esperarEstado($creado, 201);
    $ruta = $creado->cabecera('Location');
    afirmar(validarEsquema($creado->datos(), ['$ref' => '#/components/schemas/Producto'], $openapi) === [], 'el creado no cumple el esquema');
    esperarEstado(pedir($api, 'PATCH', $ruta, $admin, ['pvp' => 84.9]), 200);
    afirmar(pedir($api, 'GET', $ruta)->datos()['pvp'] === 84.9, 'el precio no ha cambiado');
    esperarEstado(pedir($api, 'PUT', "$ruta/stock/2", $admin, ['unidades' => 3]), 201);
    afirmar(pedir($api, 'GET', "$ruta/stock", $admin)->datos()['total'] === 3, 'el stock no suma 3');
    esperarEstado(pedir($api, 'DELETE', $ruta, $admin), 204);
    esperarEstado(pedir($api, 'GET', $ruta), 404);
}, $resultados);
// Negativas: lo que debe fallar, falla con el código correcto
$negativas = [
    ['GET', '/productos/999', [], null, 404],
    ['GET', '/productos/1/stock/9', $gestor, null, 404],
    ['GET', '/productos?por_pagina=0', [], null, 400],
    ['DELETE', '/familias', [], null, 405],
    ['POST', '/productos', $admin, '{"nombre": ', 415],
    ['POST', '/productos', $admin + ['Content-Type' => 'application/json'], '{"nombre": ', 400],
    ['POST', '/productos', $admin, ['nombre' => 'X'], 422],
    ['POST', '/productos', $admin, ['nombre' => 'Otra 3DS', 'nombre_corto' => '3DSNG', 'pvp' => 10, 'familia' => 'CONSOL'], 409],
    ['PATCH', '/productos/1', $admin + ['If-Match' => '"version-antigua"'], ['pvp' => 1], 412],
];
foreach ($negativas as [$metodo, $ruta, $cabeceras, $cuerpo, $esperado]) {
    prueba('negativa', "$metodo $ruta -> $esperado", fn() => esperarEstado(pedir($api, $metodo, "/api/v1$ruta", $cabeceras, $cuerpo), $esperado), $resultados);
}
// Seguridad
prueba('seguridad', 'POST sin token -> 401', fn() => esperarEstado(pedir($api, 'POST', '/api/v1/productos', [], ['nombre' => 'X']), 401), $resultados);
prueba('seguridad', 'stock sin credenciales -> 401', fn() => esperarEstado(pedir($api, 'GET', '/api/v1/productos/1/stock'), 401), $resultados);
prueba('seguridad', 'DELETE con rol gestor -> 403', fn() => esperarEstado(pedir($api, 'DELETE', '/api/v1/productos/1', $gestor), 403), $resultados);
prueba('seguridad', 'los errores no enseñan SQL', function () use ($api) {
    $r = pedir($api, 'GET', "/api/v1/productos?q=' OR 1=1 --");
    afirmar(!str_contains($r->cuerpo, 'SQLSTATE') && $r->estado === 200, 'la búsqueda con comillas falla o enseña SQL');
}, $resultados);
$fallos = array_filter($resultados, fn(array $r) => !$r['ok']);
ver('pruebas', count($resultados));                          // 22
ver('fallos', array_column($fallos, 'nombre'));              // []

// ---------------------------------------------------------------------------------------------
// Fuzzing — Datos al azar: la API no debe responder NUNCA un 500
// ENLACE: https://owasp.org/www-community/Fuzzing
// ENUNCIADO EJEMPLO: 300 consultas con parámetros raros (letras, números enormes, símbolos, arrays).
// NOTA: con una semilla fija (mt_srand) el "azar" se repite igual y un fallo se puede reproducir. Un 400
//       está bien (petición mala); un 500 es un error de programación que hay que arreglar.
// ---------------------------------------------------------------------------------------------
titulo('Fuzzing');
mt_srand(2026);
$raros = ['', '-1', '0', '99999999999999999999', 'abc', '1.5', "'", '"', '<script>', '%00', 'NULL', 'true', '🎮', str_repeat('a', 500)];
$parametros = ['pagina', 'por_pagina', 'orden', 'familia', 'pvp_min', 'pvp_max', 'q', 'campos'];
$codigos = [];
for ($i = 0; $i < 300; $i++) {
    $consulta = [];
    foreach ((array) array_rand(array_flip($parametros), mt_rand(1, 3)) as $parametro) {   // con 1, array_rand no da un array
        $consulta[$parametro] = mt_rand(0, 9) === 0 ? [$raros[array_rand($raros)]] : $raros[mt_rand(0, count($raros) - 1)];
    }
    $estado = pedir($api, 'GET', '/api/v1/productos?' . http_build_query($consulta))->estado;
    $codigos[$estado] = ($codigos[$estado] ?? 0) + 1;
}
ksort($codigos);
ver('códigos recibidos', $codigos);                                   // (ver salida)
ver('¿algún 500?', isset($codigos[500]));                    // false

// ---------------------------------------------------------------------------------------------
// Medir tiempos — hrtime() y CURLINFO_TOTAL_TIME
// ENLACE: https://www.php.net/manual/es/function.hrtime.php
// ENUNCIADO EJEMPLO: ¿cuánto tarda la lista de productos? ¿Y por HTTP de verdad?
// NOTA: dentro del proceso solo se mide la API; por HTTP se suma la red, el servidor web, arrancar PHP...
//       En la terminal: curl -w "%{time_total}\n" -o /dev/null -s URL. Los tiempos dependen del equipo.
// ---------------------------------------------------------------------------------------------
titulo('Tiempos');
$inicio = hrtime(true);
for ($i = 0; $i < 50; $i++) {
    pedir($api, 'GET', '/api/v1/productos?por_pagina=50');
}
$milisegundos = (hrtime(true) - $inicio) / 1e6 / 50;
ver('ms por petición (en el proceso)', $milisegundos < 100);          // true (depende del equipo)
$servidor = servidorLocal(__DIR__ . '/../32-api-tienda/public', 'index.php');
$curl = curl_init("$servidor/api/v1/productos?por_pagina=50");
curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
curl_exec($curl);
ver('segundos por HTTP', curl_getinfo($curl, CURLINFO_TOTAL_TIME) > 0);   // true (depende del equipo)

// ---------------------------------------------------------------------------------------------
// Depurar una petición — CURLOPT_VERBOSE (como "curl -v") y X-Request-Id
// ENLACE: https://www.php.net/manual/es/function.curl-setopt.php
// ENUNCIADO EJEMPLO: la tienda asociada dice que "la API le da error": hay que ver EXACTAMENTE qué envía.
// NOTA: con CURLOPT_VERBOSE cURL escribe la conversación: "> " lo que se envía y "< " lo que llega. El
//       X-Request-Id de la respuesta permite buscar esa petición en el registro del servidor
//       (32-api-tienda/datos/api.log).
// ---------------------------------------------------------------------------------------------
titulo('Depurar');
$traza = fopen('php://temp', 'w+');
$curl = curl_init("$servidor/api/v1/productos/999");
curl_setopt_array($curl, [CURLOPT_RETURNTRANSFER => true, CURLOPT_VERBOSE => true, CURLOPT_STDERR => $traza,
                          CURLOPT_HTTPHEADER => ['Accept: application/json', 'X-Request-Id: asociada-incidencia-0042']]);
$cuerpo = curl_exec($curl);
rewind($traza);
$lineas = array_filter(explode("\n", stream_get_contents($traza)), fn($l) => preg_match('/^[<>] (GET|HTTP|X-Request-Id|Content-Type)/i', $l));
ver('conversación (resumen)', array_values(array_map('trim', $lineas)));   // (ver salida)
$ficheroRegistro = __DIR__ . '/../32-api-tienda/datos/api.log';
$registro = is_file($ficheroRegistro) ? file($ficheroRegistro, FILE_IGNORE_NEW_LINES) : [];
$encontrada = array_values(array_filter($registro, fn($l) => str_contains($l, 'asociada-incidencia-0042')));
ver('en el registro del servidor', count($encontrada) >= 1); // true

// ---------------------------------------------------------------------------------------------
// Aplicación — Del código de estado a la causa más probable
// ENUNCIADO EJEMPLO: la chuleta de depuración que BK Programación tiene pegada en la pared.
// NOTA: "la API va mal" no es un diagnóstico. El código de estado dice por dónde empezar a mirar.
// ---------------------------------------------------------------------------------------------
titulo('Aplicación');
function diagnosticar(int $codigo): string
{
    return match ($codigo) {
        0 => 'Sin respuesta: ¿URL, DNS, puerto, cortafuegos, certificado HTTPS, tiempo máximo?',
        400 => 'Petición mal hecha: revisa los parámetros y el JSON (el cuerpo del error lo dice)',
        401 => 'Falta el token o la clave de API, ha caducado o la firma no vale: pide otro',
        403 => 'Autenticado pero sin permiso: revisa el rol',
        404 => 'La ruta o el id no existen: ¿prefijo /api/v1?, ¿id correcto?, ¿barra final?',
        405 => 'Método no admitido en esa ruta: mira la cabecera Allow',
        409, 412 => 'Conflicto con el estado actual: vuelve a leer el recurso',
        415 => 'Falta Content-Type: application/json',
        422 => 'Datos que no cumplen las reglas: mira "errores"',
        429 => 'Demasiadas peticiones: espera lo que diga Retry-After',
        500 => 'Error del servidor: busca el X-Request-Id en el registro',
        502, 503, 504 => 'Servidor o pasarela caídos o lentos: reintenta con espera',
        default => 'Consulta la documentación del código',
    };
}
foreach ([0, 401, 415, 429, 503] as $codigo) {
    echo rellenar((string) $codigo, 5), diagnosticar($codigo), nl();
}
