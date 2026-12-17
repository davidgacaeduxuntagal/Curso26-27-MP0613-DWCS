<?php
/*
 * prueba1.php — Primer contacto con SimpleXML: convertir un texto XML en un objeto y leer un elemento.
 *
 * Ejecútalo en la terminal (php prueba1.php) o en el navegador.
 * Salida esperada:
 *   Primer producto: Nintendo 3DS negro
 *   Tienda: Tienda online de BK Programación
 */
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    header('Content-Type: text/plain; charset=UTF-8');       // en el navegador, como texto (no es HTML)
}

require __DIR__ . '/ejemplo.php';                            // define $xmlstr

// new SimpleXMLElement($texto) o simplexml_load_string($texto): el objeto representa el elemento RAÍZ (<catalogo>)
$catalogo = new SimpleXMLElement($xmlstr);

// Los elementos hijos se leen como propiedades y, si se repiten, como un array: familia[0], producto[0]...
echo 'Primer producto: ', $catalogo->familia[0]->producto[0]->nombre, PHP_EOL;

// Los atributos se leen como si el elemento fuera un array
echo 'Tienda: ', $catalogo['tienda'], PHP_EOL;
