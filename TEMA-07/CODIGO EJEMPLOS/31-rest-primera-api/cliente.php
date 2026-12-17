<?php
/*
 * 31-rest-primera-api/cliente.php
 *  Un cliente de la primera API REST de la tienda: hace las mismas consultas que el cliente del servicio
 *  SOAP (getFamilias, getProductosFamilia, getPVP, getStock), pero cada una es un GET a la URL del recurso
 *  y la respuesta es JSON. No hace falta WSDL ni SoapClient: basta con HTTP (cURL) y json_decode.
 *
 *  Ejecutar: arranca antes la API en otra terminal (php -S 127.0.0.1:8031 index.php) y después
 *            php cliente.php          (la URL de la API se puede cambiar con la variable de entorno API_URL)
 */
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    header('Content-Type: text/plain; charset=utf-8');
}
$api = rtrim(getenv('API_URL') ?: 'http://127.0.0.1:8031', '/') . '/api';

/** GET a la API: devuelve [código de estado, datos JSON decodificados]. Lanza RuntimeException sin respuesta. */
function getJson(string $url): array
{
    $curl = curl_init($url);
    curl_setopt_array($curl, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HTTPHEADER => ['Accept: application/json'],
        CURLOPT_TIMEOUT => 5,
    ]);
    $cuerpo = curl_exec($curl);
    if ($cuerpo === false) {
        throw new RuntimeException(curl_error($curl));
    }
    return [curl_getinfo($curl, CURLINFO_RESPONSE_CODE), json_decode($cuerpo, true)];
}

try {
    // getFamilias()
    [, $familias] = getJson("$api/familias");
    echo 'Familias: ', implode(', ', array_column($familias, 'cod')), "\n\n";

    // getProductosFamilia('CONSOL')
    [, $productos] = getJson("$api/familias/CONSOL/productos");
    echo "Productos de CONSOL:\n";
    foreach ($productos as $p) {
        printf("  %2d %-35s %8.2f €\n", $p['id'], $p['nombre'], $p['pvp']);
    }

    // getPVP(1): el precio es un campo del recurso producto
    [, $producto] = getJson("$api/productos/1");
    printf("\nPVP del producto 1 (%s): %.2f €\n", $producto['nombre'], $producto['pvp']);

    // getStock(1, 1)
    [, $stock] = getJson("$api/productos/1/stock/1");
    echo "Unidades del producto 1 en la tienda 1: {$stock['unidades']}\n";

    // Lo que SOAP devolvería como un fallo (SoapFault), en REST es un código de estado
    [$estado, $error] = getJson("$api/productos/999");
    echo "\nProducto 999 -> $estado: {$error['detail']}\n";
    [$estado, $error] = getJson("$api/familias/NADA/productos");
    echo "Familia NADA -> $estado: {$error['detail']}\n";
} catch (RuntimeException $e) {
    echo "No se puede conectar con la API en $api ({$e->getMessage()}).\n";
    echo "Arráncala antes en esta carpeta: php -S 127.0.0.1:8031 index.php\n";
    exit(1);
}
