<?php
/*
 * prueba3-crear.php — Crear un documento XML: con SimpleXML (addChild, addAttribute) y con DOMDocument.
 *
 * Ejecútalo en la terminal (php prueba3-crear.php) o en el navegador (se ve como texto).
 * Muestra el mismo pedido creado de las dos formas. Ojo con el carácter &: addChild() NO lo escapa en el texto
 * (avisa "unterminated entity reference" y lo corta); hay que escribirlo con htmlspecialchars() o asignar el texto
 * después. DOMDocument::createTextNode() escapa siempre.
 */
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    header('Content-Type: text/plain; charset=UTF-8');
}

$lineas = [
    ['id' => 1, 'nombre' => 'Nintendo 3DS negro', 'unidades' => 1, 'pvp' => 270.0],
    ['id' => 7, 'nombre' => 'Canon EOS 1000D & funda', 'unidades' => 2, 'pvp' => 490.0],
];

// 1.- SimpleXML: se parte de un texto con el elemento raíz
$pedido = new SimpleXMLElement('<?xml version="1.0" encoding="UTF-8"?><pedido/>');
$pedido->addAttribute('cliente', 'gestor');
foreach ($lineas as $l) {
    $linea = $pedido->addChild('linea');
    $linea->addAttribute('producto', (string) $l['id']);
    $linea->addChild('nombre', htmlspecialchars($l['nombre'], ENT_XML1));   // & -> &amp;
    $linea->addChild('unidades', (string) $l['unidades']);
    $linea->addChild('pvp', number_format($l['pvp'], 2, '.', ''));
}
echo "SimpleXML:\n", $pedido->asXML(), PHP_EOL;              // asXML('fichero.xml') lo guardaría en un fichero

// 2.- DOMDocument: más largo, pero con más control (sangría, nodos de texto que se escapan solos...)
$dom = new DOMDocument('1.0', 'UTF-8');
$dom->formatOutput = true;
$raiz = $dom->appendChild($dom->createElement('pedido'));
$raiz->setAttribute('cliente', 'gestor');
foreach ($lineas as $l) {
    $linea = $raiz->appendChild($dom->createElement('linea'));
    $linea->setAttribute('producto', (string) $l['id']);
    $linea->appendChild($dom->createElement('nombre'))->appendChild($dom->createTextNode($l['nombre']));
    $linea->appendChild($dom->createElement('unidades', (string) $l['unidades']));
    $linea->appendChild($dom->createElement('pvp', number_format($l['pvp'], 2, '.', '')));
}
echo "DOMDocument:\n", $dom->saveXML();

// Se puede pasar de uno a otro: dom_import_simplexml() y simplexml_import_dom()
echo PHP_EOL, 'Líneas leídas con SimpleXML desde el DOM: ', count(simplexml_import_dom($dom)->linea), PHP_EOL;
