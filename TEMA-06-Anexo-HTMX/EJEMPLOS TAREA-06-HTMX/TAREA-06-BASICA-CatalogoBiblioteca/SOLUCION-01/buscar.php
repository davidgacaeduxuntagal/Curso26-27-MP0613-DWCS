<?php
/*
 * buscar.php — La dirección a la que llama htmx (hx-get="buscar.php").
 *  - Si la petición la hace htmx: devuelve SOLO el HTML que cambia (un fragmento, sin <html> ni <head>).
 *  - Si no (alguien recarga o comparte la URL buscar.php?q=..., o sin JavaScript): la página entera, igual que index.php.
 */
// cargar las funciones y las vistas
declare(strict_types=1);

require_once __DIR__ . '/biblioteca.php';
require_once __DIR__ . '/vistas.php';

// Vary: HX-Request avisa a las cachés (la del navegador, un proxy) de que esta URL devuelve dos cosas distintas según esa cabecera
header('Vary: HX-Request');

// si no la pide htmx, la página entera: es exactamente lo que hace index.php
if (!esPeticionHtmx()) {
    require __DIR__ . '/index.php';
    exit;
}

// leer y validar los filtros, igual que en index.php
$filtros = leerFiltros($_GET);

// «Cargar más» (?pagina=2, 3...): solo las 10 filas de esa página y la nueva fila «Cargar más»; sustituyen a la fila del botón
if ($filtros['pagina'] > 1) {
    $resultado = consultarCatalogo($filtros, ($filtros['pagina'] - 1) * POR_PAGINA, POR_PAGINA);
    pintarFilas($resultado['libros']);
    pintarCargarMas($filtros, $resultado['total']);
    exit;
}

// una búsqueda nueva: el fragmento que va DENTRO de #resultados (el resumen y la tabla con los 10 primeros)
$resultado = consultarCatalogo($filtros, 0, POR_PAGINA);
pintarResultados($filtros, $resultado['total'], $resultado['libros']);
