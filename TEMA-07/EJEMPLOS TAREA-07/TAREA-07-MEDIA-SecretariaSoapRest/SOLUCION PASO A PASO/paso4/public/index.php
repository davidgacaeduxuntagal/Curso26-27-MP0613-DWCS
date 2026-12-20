<?php
/*
 * >>> PASO 4 de 6: el mismo servicio por SOAP: WSDL escrito a mano, tipos complejos, classmap y SoapFault con códigos propios <<<
 *
 * TAREA-07 MEDIA: Notas para las familias (la secretaría del IES de Rodeira por SOAP y por REST)
 *  - Controlador frontal: TODAS las peticiones entran por aquí y se reparten según la ruta:
 *        /api/v1/...  la API REST (src/Rest)
 *        /soap        el servicio SOAP (src/Soap y notas.wsdl): GET /soap?wsdl da el WSDL
 *        lo demás     la web de las familias (cliente.php), que es un CLIENTE de uno de los dos servicios
 *  - Los dos servicios publican la MISMA capa de servicio (src/ServicioNotas.php): cambia el "envoltorio".
 *  - Arrancar: php -S localhost:8000 -t public public/index.php      (y abrir http://localhost:8000)
 */
declare(strict_types=1);

use Secretaria\Bd;
use Secretaria\Rest\ApiRest;
use Secretaria\ServicioNotas;
use Secretaria\Soap\FachadaSoap;

// dejar que php -S sirva los ficheros que existen (estilos.css)
if (PHP_SAPI === 'cli-server' && is_file(__DIR__ . (parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/'))) {
    return false;
}

// cargar la configuración, el autoload y las funciones, y averiguar la ruta pedida
require_once __DIR__ . '/../arranque.php';
$ruta = rutaPedida();

// /api/v1/...: la API REST atiende la petición (sin /api/v1) y envía la respuesta
if (str_starts_with($ruta . '/', '/api/v1/')) {
    $api = new ApiRest(new ServicioNotas(Bd::pdo()));
    $respuesta = $api->atender(
        $_SERVER['REQUEST_METHOD'] ?? 'GET',
        substr($ruta, strlen('/api/v1')) ?: '/',
        $_GET,
        cabeceraAutorizacion(),
        (string) file_get_contents('php://input'),
    );
    $respuesta->enviar();
    exit;
}

// /soap: GET ?wsdl → el WSDL con la dirección de ESTE servidor; POST → un sobre SOAP (handle)
if ($ruta === '/soap') {
    if (isset($_GET['wsdl'])) {
        header('Content-Type: text/xml; charset=utf-8');
        echo FachadaSoap::wsdl('http://' . ($_SERVER['HTTP_HOST'] ?? 'localhost') . carpetaBase() . '/soap');
        exit;
    }
    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
        http_response_code(405);
        header('Allow: POST');
        header('Content-Type: text/plain; charset=utf-8');
        echo 'El servicio SOAP se usa con POST. Su descripción está en /soap?wsdl';
        exit;
    }
    FachadaSoap::crearServidor(new ServicioNotas(Bd::pdo()))->handle();
    exit;                            // NADA después de handle(): se añadiría al XML de la respuesta
}

// TODO: el resto de rutas son la web de las familias (el cliente)
echo '<!DOCTYPE html><html lang="es"><head><meta charset="UTF-8"><title>Secretaría</title></head><body>'
    . '<h1>Secretaría del IES de Rodeira</h1><p>Servicios: la API REST en <code>/api/v1</code>.</p></body></html>';
