<?php
/*
 * 51-grpc/web/index.php
 *  El servicio gRPC "Carta" del Bar Baio servido con gRPC-Web, la variante de gRPC que funciona sobre
 *  HTTP/1.1 (gRPC "puro" necesita HTTP/2 y un servidor que lo hable de principio a fin, como RoadRunner
 *  u OpenSwoole; php -S y el Apache de XAMPP con mod_php no sirven).
 *
 *  Arrancar (desde esta carpeta):    php -S 127.0.0.1:8051 index.php
 *  Probar: ../grpc.php (arranca este servidor y lo llama con Api\Grpc::llamarWeb) o cliente.php de esta
 *  carpeta (otra terminal: php cliente.php). GET / muestra los métodos disponibles.
 */
declare(strict_types=1);

require_once __DIR__ . '/../../09-comun-api/utilidades.php';

use Api\Grpc;
use Baio\BaseDatos;
use Baio\RepositorioPlatos;
use Baio\ServicioCarta;

$servicio = new ServicioCarta(new RepositorioPlatos(BaseDatos::abrir()));   // en memoria: solo lectura
$ruta = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
    header('Content-Type: text/plain; charset=utf-8');
    echo "Servicio gRPC-Web baio.carta.v1.Carta\n\n";
    foreach (['ObtenerPlato', 'ListarPlatos', 'SeguirPlatos'] as $metodo) {
        echo "POST /baio.carta.v1.Carta/$metodo   (Content-Type: application/grpc-web+proto)\n";
    }
    return;
}
if (!str_starts_with($ruta, '/baio.carta.v1.Carta/')) {
    http_response_code(404);
    return;
}

[$cabeceras, $cuerpo] = Grpc::atenderWeb($servicio, $ruta, (string) file_get_contents('php://input'));
foreach ($cabeceras as $nombre => $valor) {
    header("$nombre: $valor");
}
header('Access-Control-Allow-Origin: *');                       // gRPC-Web suele usarse desde el navegador
echo $cuerpo;
