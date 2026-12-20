<?php
/* jugadores.php — Listado con el código de barras de cada jugador (SVG generado con picqer). */
declare(strict_types=1);
$blade = require __DIR__ . '/../arranque.php';

use Clases\Jugadores;
use Picqer\Barcode\BarcodeGeneratorSVG;

$generador = new BarcodeGeneratorSVG();
$jugadores = (new Jugadores())->recuperarJugadores();
foreach ($jugadores as $j) {
    // getBarcode(código, tipo, ancho de cada barra, alto, color)
    $svg = $generador->getBarcode($j->barcode, $generador::TYPE_EAN_13, 2, 40, 'white');
    $j->svg = substr($svg, strpos($svg, '<svg'));   // sin la cabecera <?xml ...> ni el DOCTYPE
}
echo $blade->run('vjugadores', [
    'titulo' => 'Jugadores',
    'encabezado' => 'Listado de jugadores',
    'jugadores' => $jugadores,
    'mensaje' => flash(),
]);
