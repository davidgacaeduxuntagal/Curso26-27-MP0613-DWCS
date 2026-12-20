<?php
/*
 * 34-rest-consultas/rest-consultas.php
 *  COLECCIONES GRANDES: PAGINAR, FILTRAR, ORDENAR Y ELEGIR CAMPOS en la API REST de la tienda.
 *  Clases y funciones: Tienda\ApiTienda, Tienda\RepositorioTienda (LIMIT/OFFSET, WHERE con parámetros,
 *  ORDER BY con lista blanca), Api\ClienteRest::enlaces (cabecera Link), filter_var
 *  Ejecutar: php rest-consultas.php (mejor con el depurador). Necesita la base de datos "proyecto" (carpeta
 *  datos): 26 productos de 15 familias. Los cambios que hace se deshacen al terminar.
 *
 *  Una colección no se devuelve entera: se pide por PÁGINAS (?pagina=2&por_pagina=10). Los filtros
 *  (?familia=TV&pvp_max=200), el orden (?orden=-pvp) y los campos (?campos=id,nombre) son parámetros de la
 *  consulta. Todo lo que llega se valida: un parámetro imposible es un 400 con la lista de errores.
 *
 *  Cómo trabajar este fichero:
 *   1. Pon un punto de ruptura en la primera línea de código y ejecuta en modo depuración.
 *   2. Avanza con F10; en pedir() usa F11 para llegar a ApiTienda::listar() y RepositorioTienda::productos().
 *   3. Los comentarios a la derecha indican el resultado esperado.
 */
require_once __DIR__ . '/../09-comun-api/utilidades.php';

use Api\ClienteRest;

[$api, $repositorio] = apiTiendaDePrueba();

// ---------------------------------------------------------------------------------------------
// Página -> LIMIT y OFFSET — La paginación más sencilla
// ENLACE: https://mariadb.com/kb/en/limit/
// ENUNCIADO EJEMPLO: el catálogo de la web muestra los productos de 8 en 8.
// NOTA: página 1 -> OFFSET 0, página 2 -> OFFSET 8... OFFSET = (pagina - 1) * por_pagina. El total
//       de páginas es ceil(total / por_pagina).
// ---------------------------------------------------------------------------------------------
titulo('LIMIT y OFFSET');
$porPagina = 8;
$total = $repositorio->contarProductos();
ver('total de productos', $total);                           // 26
ver('páginas', (int) ceil($total / $porPagina));             // 4
$pagina4 = $repositorio->productos([], [], $porPagina, (4 - 1) * $porPagina);
ver('página 4', array_column($pagina4, 'nombre_corto'));     // ['TSSD16GBC10J', 'ZENMP48GB300']

// ---------------------------------------------------------------------------------------------
// La respuesta paginada — datos + meta + enlaces (y la cabecera Link)
// ENLACE: https://www.rfc-editor.org/rfc/rfc8288 (Web Linking: la cabecera Link)
// ENUNCIADO EJEMPLO: GET /api/v1/productos?pagina=2&por_pagina=8
// NOTA: el cliente no "calcula" la URL de la página siguiente: la toma del enlace rel="next". Si no
//       hay "next", es la última página. X-Total-Count dice cuántos hay en total.
// ---------------------------------------------------------------------------------------------
titulo('Respuesta paginada');
$respuesta = pedir($api, 'GET', '/api/v1/productos?pagina=2&por_pagina=8');
$cuerpo = $respuesta->datos();
ver('meta', $cuerpo['meta']);                                         // (ver salida)
ver('ids', array_column($cuerpo['datos'], 'id'));            // [9, 10, 11, 12, 13, 14, 15, 16]
ver('X-Total-Count', $respuesta->cabecera('X-Total-Count')); // "26"
$enlaces = ClienteRest::enlaces($respuesta->cabecera('Link'));
ver('rel de Link', array_keys($enlaces));                    // ['self', 'first', 'prev', 'next', 'last']
ver('next', $enlaces['next']);                               // "/api/v1/productos?pagina=3&por_pagina=8"
$ultima = pedir($api, 'GET', '/api/v1/productos?pagina=4&por_pagina=8');
ver('¿la última tiene next?', isset(ClienteRest::enlaces($ultima->cabecera('Link'))['next'])); // false
ver('un producto de la lista', $cuerpo['datos'][0]);                  // (ver salida: sin "descripcion")

// ---------------------------------------------------------------------------------------------
// Validar los parámetros — Límites y tipos (400 con la lista de errores)
// ENLACE: https://www.php.net/manual/es/filter.filters.validate.php
// ENUNCIADO EJEMPLO: alguien pide ?por_pagina=100000 para descargarse todo el catálogo de golpe.
// NOTA: por_pagina tiene un MÁXIMO (aquí 50): protege al servidor. Una página que no existe no es
//       un error: devuelve una lista vacía.
// ---------------------------------------------------------------------------------------------
titulo('Validar parámetros');
$demasiados = pedir($api, 'GET', '/api/v1/productos?por_pagina=100000&pagina=dos');
ver('estado', $demasiados->estado);                          // 400
ver('errores', $demasiados->datos()['errores']);                      // (ver salida)
$repetido = pedir($api, 'GET', '/api/v1/productos?pagina[]=1');       // llega como array, no como texto
ver('pagina[]=1', $repetido->datos()['errores']);                     // (ver salida)
$vacia = pedir($api, 'GET', '/api/v1/productos?pagina=99');
ver('página 99', [$vacia->estado, count($vacia->datos()['datos'])]); // [200, 0]

// ---------------------------------------------------------------------------------------------
// Filtros — Cada filtro es un parámetro de la consulta
// ENLACE: https://www.php.net/manual/es/pdo.prepared-statements.php
// ENUNCIADO EJEMPLO: memorias flash de menos de 35 €; productos con "canon" en el nombre; los de una familia.
// NOTA: en el repositorio, cada filtro añade una condición al WHERE con un PARÁMETRO (:familia...), nunca
//       concatenando el texto que llega. /familias/TV/productos es lo mismo que /productos?familia=TV,
//       pero da 404 si la familia no existe.
// ---------------------------------------------------------------------------------------------
titulo('Filtros');
$cortos = fn(string $url) => array_column(pedir($api, 'GET', $url)->datos()['datos'] ?? [], 'nombre_corto');
ver('MEMFLA <= 35 €', $cortos('/api/v1/productos?familia=MEMFLA&pvp_max=35')); // ['KSTDT101G2', 'KSTMSDHC8GB', 'TSSD16GBC10J']
ver('q=canon', $cortos('/api/v1/productos?q=canon'));        // ['IXUS115HSAZ', 'LEGRIAFS306', 'PIXMAIP4850', 'PIXMAMP252', 'PWSHTA3100PT']
ver('de 200 a 300 €', $cortos('/api/v1/productos?pvp_min=200&pvp_max=300')); // ['3DSNG', 'EEEPC1005PXD', 'HPMIN1103120', 'PAPYRE62GB', 'SMSN150101LD']
ver('/familias/TV/productos', $cortos('/api/v1/familias/TV/productos')); // ['BRAVIA2BX400', 'LGM237WDP']
ver('familia que no existe', pedir($api, 'GET', '/api/v1/familias/MOVIL/productos')->estado); // 404
ver('pvp_max=barato', pedir($api, 'GET', '/api/v1/productos?pvp_max=barato')->datos()['errores']); // (ver salida)
ver('pvp_max=35,5 (coma)', pedir($api, 'GET', '/api/v1/productos?pvp_max=35,5')->estado); // 400

// ---------------------------------------------------------------------------------------------
// Ordenar — ?orden=-pvp,nombre (un - delante = descendente) con LISTA BLANCA
// ENLACE: https://cheatsheetseries.owasp.org/cheatsheets/SQL_Injection_Prevention_Cheat_Sheet.html
// ENUNCIADO EJEMPLO: los productos del más caro al más barato y, a igual precio, por nombre.
// NOTA: ORDER BY no admite parámetros (?): una consulta preparada solo sustituye VALORES, no nombres de
//       columnas. Por eso el campo se compara con una lista de los permitidos (RepositorioTienda::ORDENABLES)
//       y solo entonces se pone en el SQL. Cualquier otra cosa -> 400.
// ---------------------------------------------------------------------------------------------
titulo('Ordenar');
$caros = pedir($api, 'GET', '/api/v1/productos?orden=-pvp,nombre&por_pagina=3&campos=nombre_corto,pvp')->datos()['datos'];
ver('los 3 más caros', array_map(fn($p) => "{$p['nombre_corto']} ({$p['pvp']})", $caros)); // ['PBELLI810323 (761.8)', 'ACERAX3950 (410)', 'PS3320GB (380)']
$empate = pedir($api, 'GET', '/api/v1/productos?pvp_min=270&pvp_max=270&orden=-pvp,nombre&campos=nombre')->datos()['datos'];
ver('a igual precio (270 €), por nombre', array_column($empate, 'nombre')); // ['HP Mini 110-3120 10.1LED N455 1GB 250GB W7S negro', 'Nintendo 3DS negro']
$ataque = pedir($api, 'GET', '/api/v1/productos?orden=' . rawurlencode('pvp; DROP TABLE productos'));
ver('orden malicioso', [$ataque->estado, $ataque->datos()['errores']['orden']]); // [400, 'Se puede ordenar por: id, nombre, pvp, familia']
ver('¿sigue la tabla?', $repositorio->contarProductos());    // 26

// ---------------------------------------------------------------------------------------------
// Elegir campos — ?campos=id,nombre,pvp (respuestas más ligeras)
// ENLACE: https://learn.microsoft.com/es-es/azure/architecture/best-practices/api-design#filter-and-paginate-data
// ENUNCIADO EJEMPLO: el lector de códigos del almacén solo necesita el nombre corto y el precio.
// NOTA: la lista no trae la descripción (es larga): está en el detalle (GET /productos/{id}) o se pide
//       con ?campos=...,descripcion. Así se evita el "over-fetching" (recibir datos que no se usan);
//       GraphQL lo lleva más lejos (50-graphql).
// ---------------------------------------------------------------------------------------------
titulo('Campos');
$normal = pedir($api, 'GET', '/api/v1/productos?por_pagina=50');
$ligero = pedir($api, 'GET', '/api/v1/productos?por_pagina=50&campos=nombre_corto,pvp');
$completo = pedir($api, 'GET', '/api/v1/productos?por_pagina=50&campos=id,nombre,nombre_corto,descripcion,pvp,familia,_links');
ver('producto ligero', $ligero->datos()['datos'][0]);                 // (ver salida)
ver('bytes ligero / normal / con descripción', [strlen($ligero->cuerpo), strlen($normal->cuerpo), strlen($completo->cuerpo)]); // [1442, 6762, 21880]
ver('campos=nombre,foto', pedir($api, 'GET', '/api/v1/productos?campos=nombre,foto')->datos()['errores']); // (ver salida)

// ---------------------------------------------------------------------------------------------
// Paginación por cursor — "dame los 5 siguientes al último que vi"
// ENLACE: https://use-the-index-luke.com/no-offset
// ENUNCIADO EJEMPLO: mientras Juan pasa páginas del catálogo, María borra un producto.
// NOTA: con OFFSET, si se borra un elemento de una página ya vista, todos se "mueven" uno y la página
//       siguiente se SALTA uno. Con un cursor (id > último visto) no pasa, y además es más rápido con
//       tablas enormes (OFFSET 100000 obliga a recorrer 100000 filas).
// ---------------------------------------------------------------------------------------------
titulo('Cursor');
$pagina1 = $repositorio->productos([], [['id', 'ASC']], 5, 0);
ver('página 1 (ids)', array_column($pagina1, 'id'));        // [1, 2, 3, 4, 5]
$repositorio->borrarProducto(2);                                      // mientras tanto, se borra el 2
$conOffset = $repositorio->productos([], [['id', 'ASC']], 5, 5);
ver('página 2 con OFFSET', array_column($conOffset, 'id'));  // [7, 8, 9, 10, 11]
$ultimoVisto = end($pagina1)['id'];
$conCursor = $repositorio->productosDesde($ultimoVisto, 5);
ver('página 2 con cursor', array_column($conCursor, 'id'));  // [6, 7, 8, 9, 10]

// ---------------------------------------------------------------------------------------------
// Aplicación — Recorrer TODAS las páginas siguiendo los enlaces "next"
// ENUNCIADO EJEMPLO: la lista de precios de las cámaras, videocámaras y televisores de menos de 200 €,
//                    del más barato al más caro, para el folleto de la tienda.
// NOTA: el bucle no sabe cuántas páginas hay: sigue "next" mientras exista. Es lo que hace
//       ClienteRest::todos() con HTTP de verdad (37-rest-cliente-php).
// ---------------------------------------------------------------------------------------------
titulo('Aplicación');
$folleto = [];
$peticiones = 0;
foreach (['CAMARA', 'VIDEOC', 'TV'] as $familia) {
    $url = "/api/v1/familias/$familia/productos?pvp_max=200&orden=pvp&por_pagina=2&campos=nombre,pvp";
    while ($url !== null) {
        $respuesta = pedir($api, 'GET', $url);
        $peticiones++;
        foreach ($respuesta->datos()['datos'] as $producto) {
            $folleto[] = sprintf('%s: %.2f €', $producto['nombre'], $producto['pvp']);
        }
        $url = ClienteRest::enlaces($respuesta->cabecera('Link'))['next'] ?? null;
    }
}
ver('peticiones', $peticiones);                              // 4
ver('folleto', $folleto);                                             // (ver salida)
