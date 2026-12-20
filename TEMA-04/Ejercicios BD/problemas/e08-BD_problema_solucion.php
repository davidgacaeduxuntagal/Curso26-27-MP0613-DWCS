<?php
/*
 * e08-BD_problema_solucion.php
 *  (FICHERO CON LAS SOLUCIONES)
 *  Problemas de: la página del listado (URL con estado, paginación, filtros, cabeceras ordenables, borrado
 *  por POST). Son funciones que se pueden probar en la terminal, sin navegador.
 *  (repasa ../e08-BD.php)
 *
 *  Resuelve cada problema donde se indica y ejecútalo en modo depuración para comprobarlo.
 */
require_once __DIR__ . '/../utilidades.php';

// =============================================================================================
// PROBLEMA 1. URLs cortas
//  Escribe urlCorta(string $pagina, array $estado): string que construya la URL con http_build_query pero
//  sin los valores por defecto (q = '', orden = 'nombre', sentido = 'asc', pagina = 1), para que los
//  enlaces queden limpios. Si no queda ningún parámetro, solo la página: "listado.php".
// =============================================================================================
titulo('Problema 1');
$porDefecto = ['q' => '', 'orden' => 'nombre', 'sentido' => 'asc', 'pagina' => 1];
// completa aquí tu solución
// ---- SOLUCIÓN ----
function urlCorta(string $pagina, array $estado): string
{
    $porDefecto = ['q' => '', 'orden' => 'nombre', 'sentido' => 'asc', 'pagina' => 1];
    $parametros = array_filter($estado, fn($valor, $clave) => ($porDefecto[$clave] ?? null) !== $valor, ARRAY_FILTER_USE_BOTH);
    return $parametros === [] ? $pagina : $pagina . '?' . http_build_query($parametros);
}

ver('todo por defecto', urlCorta('listado.php', $porDefecto));             // "listado.php"
ver('página 3', urlCorta('listado.php', ['pagina' => 3] + $porDefecto));   // "listado.php?pagina=3"
ver('búsqueda y orden', urlCorta('listado.php', ['q' => 'disco 1TB', 'orden' => 'precio', 'sentido' => 'desc', 'pagina' => 1])); // "listado.php?q=disco+1TB&orden=precio&sentido=desc"

// =============================================================================================
// PROBLEMA 2. Los enlaces de paginación con puntos suspensivos
//  Con 20 páginas no caben todos los números. Escribe enlacesPaginacion(int $actual, int $total,
//  int $alrededor): array que devuelva la primera página, la última, y las que están a $alrededor o menos
//  de la actual, con '…' donde se saltan páginas. Si el salto es de una sola página, se pone el número
//  en lugar de '…'. Ejemplo: (6, 20, 2) -> [1, '…', 4, 5, 6, 7, 8, '…', 20].
// =============================================================================================
titulo('Problema 2');
// completa aquí tu solución
// ---- SOLUCIÓN ----
function enlacesPaginacion(int $actual, int $total, int $alrededor): array
{
    $visibles = [];
    for ($p = 1; $p <= $total; $p++) {
        if ($p === 1 || $p === $total || abs($p - $actual) <= $alrededor) {
            $visibles[] = $p;
        }
    }
    $enlaces = [];
    $anterior = 0;
    foreach ($visibles as $p) {
        if ($p - $anterior === 2) {
            $enlaces[] = $p - 1;                     // salta una sola: mejor el número
        } elseif ($p - $anterior > 2) {
            $enlaces[] = '…';
        }
        $enlaces[] = $p;
        $anterior = $p;
    }
    return $enlaces;
}

ver('(6, 20, 2)', enlacesPaginacion(6, 20, 2));                            // [1, '…', 4, 5, 6, 7, 8, '…', 20]
ver('(1, 20, 2)', enlacesPaginacion(1, 20, 2));                            // [1, 2, 3, '…', 20]
ver('(5, 20, 2)', enlacesPaginacion(5, 20, 2));                            // [1, 2, 3, 4, 5, 6, 7, '…', 20]
ver('(20, 20, 1)', enlacesPaginacion(20, 20, 1));                          // [1, '…', 19, 20]
ver('(2, 4, 2)', enlacesPaginacion(2, 4, 2));                              // [1, 2, 3, 4]

// =============================================================================================
// PROBLEMA 3. Leer los filtros del listado
//  El listado admite ?q=...&familia=...&max=...&pagina=... Escribe leerFiltros(array $get, array $familias):
//  array que devuelva los cuatro valores ya validados: q (sin espacios alrededor, como mucho 30
//  caracteres), familia (uno de los códigos de $familias o ''), max (precio máximo como float mayor que 0,
//  admitiendo coma decimal, o null) y pagina (entero >= 1; si no vale, 1).
// =============================================================================================
titulo('Problema 3');
$familias = ['CONSOL' => 'Consolas', 'MEMFLA' => 'Memorias flash'];
$peticiones = [
    'normal' => ['q' => '  kingston ', 'familia' => 'MEMFLA', 'max' => '19,99', 'pagina' => '2'],
    'manipulada' => ['q' => str_repeat('x', 40), 'familia' => "CONSOL' OR '1", 'max' => '-5', 'pagina' => '2abc'],
    'vacía' => [],
];
// completa aquí tu solución
// ---- SOLUCIÓN ----
function leerFiltros(array $get, array $familias): array
{
    $familia = (string) ($get['familia'] ?? '');
    $max = filter_var(str_replace(',', '.', (string) ($get['max'] ?? '')), FILTER_VALIDATE_FLOAT);
    return [
        'q' => mb_substr(trim((string) ($get['q'] ?? '')), 0, 30),
        'familia' => array_key_exists($familia, $familias) ? $familia : '',
        'max' => $max !== false && $max > 0 ? $max : null,
        'pagina' => filter_var($get['pagina'] ?? 1, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'default' => 1]]),
    ];
}

ver('normal', leerFiltros($peticiones['normal'], $familias));              // ['q' => 'kingston', 'familia' => 'MEMFLA', 'max' => 19.99, 'pagina' => 2]
ver('manipulada', leerFiltros($peticiones['manipulada'], $familias));      // ['q' => 'xxxxxxxxxxxxxxxxxxxxxxxxxxxxxx', 'familia' => '', 'max' => NULL, 'pagina' => 1]
ver('vacía', leerFiltros($peticiones['vacía'], $familias));                // ['q' => '', 'familia' => '', 'max' => NULL, 'pagina' => 1]

// =============================================================================================
// PROBLEMA 4. La cabecera de una columna ordenable
//  Escribe enlaceOrden(string $clave, string $titulo, array $estado): string que devuelva el enlace de la
//  cabecera: <a href="?orden=precio&amp;sentido=asc&amp;pagina=1">Precio</a>. Si la columna es la del
//  orden actual, el enlace cambia el sentido y el título lleva ▲ (asc) o ▼ (desc). Conserva la búsqueda q,
//  vuelve a la página 1 y escapa todo (href y título).
// =============================================================================================
titulo('Problema 4');
$estado = ['q' => 'tv "4k"', 'orden' => 'precio', 'sentido' => 'asc', 'pagina' => 3];
// completa aquí tu solución
// ---- SOLUCIÓN ----
function enlaceOrden(string $clave, string $titulo, array $estado): string
{
    $activa = ($estado['orden'] ?? '') === $clave;
    $sentido = $activa && ($estado['sentido'] ?? 'asc') === 'asc' ? 'desc' : 'asc';
    $flecha = $activa ? (($estado['sentido'] ?? 'asc') === 'asc' ? ' ▲' : ' ▼') : '';
    $url = '?' . http_build_query(['q' => $estado['q'] ?? '', 'orden' => $clave, 'sentido' => $sentido, 'pagina' => 1]);
    return '<a href="' . htmlspecialchars($url) . '">' . htmlspecialchars($titulo) . $flecha . '</a>';
}

ver('precio (activa)', enlaceOrden('precio', 'Precio', $estado));          // "<a href="?q=tv+%224k%22&amp;orden=precio&amp;sentido=desc&amp;pagina=1">Precio ▲</a>"
ver('nombre', enlaceOrden('nombre', 'Nombre <corto>', $estado));           // "<a href="?q=tv+%224k%22&amp;orden=nombre&amp;sentido=asc&amp;pagina=1">Nombre &lt;corto&gt;</a>"

// =============================================================================================
// PROBLEMA 5. Decidir qué hace la petición de borrado
//  Separa la lógica del borrado de la página para poder probarla: escribe decidirBorrado(string $metodo,
//  array $post, callable $borrar): array que devuelva ['estado' => 405] si no es POST; ['estado' => 400]
//  si el id no es un entero > 0 o la acción no es 'borrar'; y si todo es correcto, llame a $borrar($id) y
//  devuelva ['estado' => 303, 'location' => 'listado.php?mensaje=borrado'] (o mensaje=no-existe si
//  $borrar devuelve false). Se prueba con un $borrar falso que anota los id que recibe.
// =============================================================================================
titulo('Problema 5');
$borrados = [];
$borrarFalso = function (int $id) use (&$borrados): bool {
    $borrados[] = $id;
    return $id === 5;                                   // solo existe el producto 5
};
// completa aquí tu solución
// ---- SOLUCIÓN ----
function decidirBorrado(string $metodo, array $post, callable $borrar): array
{
    if ($metodo !== 'POST') {
        return ['estado' => 405];
    }
    $id = filter_var($post['id'] ?? '', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    if ($id === false || ($post['accion'] ?? '') !== 'borrar') {
        return ['estado' => 400];
    }
    $mensaje = $borrar($id) ? 'borrado' : 'no-existe';
    return ['estado' => 303, 'location' => 'listado.php?mensaje=' . $mensaje];
}

ver('GET', decidirBorrado('GET', ['id' => '5', 'accion' => 'borrar'], $borrarFalso)); // ['estado' => 405]
ver('id malo', decidirBorrado('POST', ['id' => '5 OR 1=1', 'accion' => 'borrar'], $borrarFalso)); // ['estado' => 400]
ver('sin acción', decidirBorrado('POST', ['id' => '5'], $borrarFalso));    // ['estado' => 400]
ver('correcto', decidirBorrado('POST', ['id' => '5', 'accion' => 'borrar'], $borrarFalso)); // ['estado' => 303, 'location' => 'listado.php?mensaje=borrado']
ver('no existe', decidirBorrado('POST', ['id' => '8', 'accion' => 'borrar'], $borrarFalso)); // ['estado' => 303, 'location' => 'listado.php?mensaje=no-existe']
ver('ids que llegaron a $borrar', $borrados);                              // [5, 8]
