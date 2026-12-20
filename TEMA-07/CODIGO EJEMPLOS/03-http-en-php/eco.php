<?php
/*
 * 03-http-en-php/eco.php
 *  Un "servidor eco": responde a CUALQUIER petición con un JSON que cuenta lo que PHP ha recibido (método,
 *  ruta, parámetros, cabeceras, $_POST y el cuerpo en bruto). Sirve para ver cómo le llega a PHP cada tipo
 *  de petición que hace un cliente de una API. Además:
 *    /estado/{código}   responde con ese código de estado (201 con Location, 204 sin cuerpo, 404, 500...)
 *    /lento             tarda 3 segundos en responder (para probar el tiempo máximo de un cliente)
 *
 *  Arrancar (en esta carpeta):   php -S 127.0.0.1:8003 eco.php
 *  Probar:  curl -i "http://127.0.0.1:8003/productos/3?campos=pvp"
 *           curl -i -X PUT http://127.0.0.1:8003/productos/3 -H "Content-Type: application/json" -d "{\"pvp\":25}"
 *  o con cliente-eco.php, que lo arranca él solo y le hace una petición de cada tipo.
 */
declare(strict_types=1);

$metodo = $_SERVER['REQUEST_METHOD'];
$ruta = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// Un código de estado elegido: el código y las cabeceras se envían ANTES que el cuerpo
if (preg_match('#^/estado/([1-5]\d\d)$#', $ruta, $m)) {
    $codigo = (int) $m[1];
    http_response_code($codigo);
    if ($codigo === 201) {
        header('Location: /productos/27');                     // dónde está lo que se ha creado
    }
    if ($codigo === 204 || $codigo === 304) {                   // 204 y 304 no llevan cuerpo
        return;
    }
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['estado' => $codigo]);
    return;
}
if ($ruta === '/lento') {
    sleep(3);
}

// El eco: todo lo que ha llegado
$cabeceras = [];
foreach ($_SERVER as $clave => $valor) {                        // HTTP_ACCEPT_LANGUAGE -> Accept-Language
    if (str_starts_with($clave, 'HTTP_')) {
        $cabeceras[ucwords(strtolower(str_replace('_', '-', substr($clave, 5))), '-')] = $valor;
    }
}
$cuerpo = file_get_contents('php://input');                     // el cuerpo "en bruto", sea del tipo que sea
$eco = [
    'metodo' => $metodo,                                        // $_SERVER['REQUEST_METHOD']
    'ruta' => $ruta,
    '$_GET' => $_GET,                                           // los parámetros de la URL, con cualquier método
    'Content-Type' => $_SERVER['CONTENT_TYPE'] ?? null,         // estas dos no llevan el prefijo HTTP_
    'Content-Length' => $_SERVER['CONTENT_LENGTH'] ?? null,
    'cabeceras' => $cabeceras,
    '$_POST' => $_POST,                                         // SOLO con POST y formularios (urlencoded o multipart)
    'php://input' => $cuerpo,
    'json' => json_decode($cuerpo, true),                       // null si el cuerpo no es JSON
];
header('Content-Type: application/json; charset=utf-8');
header('X-Eco: si');                                            // una cabecera propia (las X- son de la aplicación)
echo json_encode($eco, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
