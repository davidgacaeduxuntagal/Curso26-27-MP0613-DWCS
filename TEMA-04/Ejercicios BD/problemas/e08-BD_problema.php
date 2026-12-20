<?php
/*
 * e08-BD_problema.php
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

// =============================================================================================
// PROBLEMA 2. Los enlaces de paginación con puntos suspensivos
//  Con 20 páginas no caben todos los números. Escribe enlacesPaginacion(int $actual, int $total,
//  int $alrededor): array que devuelva la primera página, la última, y las que están a $alrededor o menos
//  de la actual, con '…' donde se saltan páginas. Si el salto es de una sola página, se pone el número
//  en lugar de '…'. Ejemplo: (6, 20, 2) -> [1, '…', 4, 5, 6, 7, 8, '…', 20].
// =============================================================================================
titulo('Problema 2');
// completa aquí tu solución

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
