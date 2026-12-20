<?php
/*
 * prueba2-recorrer.php — Recorrer un XML con SimpleXML: foreach, atributos, conversión de tipos, count() y XPath.
 *
 * Ejecútalo en la terminal (php prueba2-recorrer.php) o en el navegador.
 * Salida esperada (resumida):
 *   [CONSOL] Consolas: 2 productos
 *     -  1 Nintendo 3DS negro                270,00 € (3 unidades)
 *   ...
 *   Productos con más de 400 €: Canon EOS 1000D
 *   Valor del stock: 3.310,00 €
 */
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    header('Content-Type: text/plain; charset=UTF-8');
}

require __DIR__ . '/ejemplo.php';
$catalogo = simplexml_load_string($xmlstr);                  // false si el XML no es válido (ver prueba4)

$valorStock = 0.0;
foreach ($catalogo->familia as $familia) {                   // foreach recorre los elementos <familia>
    // Un elemento o un atributo es un objeto SimpleXMLElement: (string), (int) o (float) lo convierten en un valor
    $cod = (string) $familia['cod'];
    echo "[$cod] {$familia->nombre}: ", count($familia->producto), ' productos', PHP_EOL;

    foreach ($familia->producto as $producto) {
        $pvp = (float) $producto->pvp;
        $unidades = 0;
        foreach ($producto->stock as $stock) {
            $unidades += (int) $stock;
        }
        $valorStock += $pvp * $unidades;
        printf("  - %2d %-32s %8s € (%d unidades)\n", (int) $producto['id'], $producto->nombre,
            number_format($pvp, 2, ',', '.'), $unidades);
    }
}

// XPath: una consulta que devuelve un array con los elementos que cumplen la condición
$caros = $catalogo->xpath('//producto[pvp > 400]/nombre');
echo 'Productos con más de 400 €: ', implode(', ', array_map('strval', $caros)), PHP_EOL;
echo 'Valor del stock: ', number_format($valorStock, 2, ',', '.'), ' €', PHP_EOL;

// Comparar un elemento con un texto sin convertirlo: SimpleXMLElement no es un string
$primera = $catalogo->familia[0]['cod'];
var_dump($primera === 'CONSOL');                             // bool(false): es un objeto
var_dump((string) $primera === 'CONSOL');                    // bool(true)
