<?php
/*
 * 51-grpc/web/cliente.php
 *  Cliente de terminal del servicio gRPC-Web de la carta. Con el servidor arrancado en otra terminal
 *  (php -S 127.0.0.1:8051 index.php), ejecuta:   php cliente.php [id]
 */
declare(strict_types=1);

require_once __DIR__ . '/../../09-comun-api/utilidades.php';

use Api\Grpc;
use Baio\Grpc\FiltroPlatos;
use Baio\Grpc\ListaPlatos;
use Baio\Grpc\PedirPlato;
use Baio\Grpc\Plato;

$base = (getenv('GRPC_URL') ?: 'http://127.0.0.1:8051') . '/baio.carta.v1.Carta';
$id = (int) ($argv[1] ?? 1);

$resultado = Grpc::llamarWeb("$base/ObtenerPlato", new PedirPlato(['id' => $id]), Plato::class);
echo "ObtenerPlato($id): estado {$resultado['estado']} (" . Grpc::ESTADOS[$resultado['estado']] . ") {$resultado['detalle']}\n";
foreach ($resultado['mensajes'] as $plato) {
    echo '  ', $plato->serializeToJsonString(), "\n";
}

$resultado = Grpc::llamarWeb("$base/ListarPlatos", new FiltroPlatos(['categoria' => 'postres']), ListaPlatos::class);
echo "ListarPlatos(postres): estado {$resultado['estado']}\n";
foreach (($resultado['mensajes'][0] ?? null)?->getPlatos() ?? [] as $plato) {
    printf("  %-22s %6.2f €\n", $plato->getNombre(), $plato->getPrecio());
}
