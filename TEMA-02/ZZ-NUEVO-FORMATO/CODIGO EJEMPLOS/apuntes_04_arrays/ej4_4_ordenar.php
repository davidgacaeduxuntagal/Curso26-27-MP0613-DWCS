<?php
/*
 * ej4_4_ordenar.php — Funciones para trabajar con arrays (2): ordenar, combinar, extraer y transformar
 * ENLACE: https://www.php.net/manual/es/array.sorting.php
 */
$notas = ["Uxía" => 8, "Breixo" => 6, "Antía" => 9, "Xoán" => 6];

$copia = $notas;
sort($copia);          // ordena los valores y PIERDE las claves (las renumera)
print_r($copia);       // [6, 6, 8, 9]

$copia = $notas;
asort($copia);         // ordena por valor y CONSERVA las claves
print_r($copia);       // [Breixo => 6, Xoán => 6, Uxía => 8, Antía => 9]

$copia = $notas;
arsort($copia);        // por valor, de mayor a menor
echo array_key_first($copia), "\n";   // Antía

$copia = $notas;
ksort($copia);         // por clave (krsort: al revés)
echo implode(", ", array_keys($copia)), "\n";   // Antía, Breixo, Uxía, Xoán

// usort / uasort / uksort: con una función que compara dos elementos (devuelve <0, 0 o >0)
$alumnos = [
    ['nombre' => 'Uxía', 'nota' => 8],
    ['nombre' => 'Breixo', 'nota' => 6],
    ['nombre' => 'Antía', 'nota' => 9],
];
usort($alumnos, fn($a, $b) => $b['nota'] <=> $a['nota']);   // de mayor a menor nota
echo implode(", ", array_column($alumnos, 'nombre')), "\n";   // Antía, Uxía, Breixo
// array_column extrae una "columna" de un array de arrays (y puede usar otra como clave)
print_r(array_column($alumnos, 'nota', 'nombre'));            // [Antía => 9, Uxía => 8, Breixo => 6]

// Combinar arrays
$a = ['x' => 1, 'y' => 2];
$b = ['y' => 20, 'z' => 30];
print_r(array_merge($a, $b));   // [x => 1, y => 20, z => 30]  (las claves de texto repetidas: gana el último)
print_r($a + $b);               // [x => 1, y => 2, z => 30]   (unión: gana el primero)
print_r([...$a, ...$b]);        // [x => 1, y => 20, z => 30]  (propagación con claves de texto: PHP 8.1)
print_r(array_merge([1, 2], [3]));   // [1, 2, 3]

// Extraer una parte
$letras = ['a', 'b', 'c', 'd', 'e'];
print_r(array_slice($letras, 1, 3));   // [b, c, d]
array_splice($letras, 1, 2, ['X']);    // quita 2 desde la posición 1 y pone 'X' en su lugar
print_r($letras);                      // [a, X, d, e]

// Diferencias, intersecciones, únicos, invertir
print_r(array_diff([1, 2, 3, 4], [2, 4]));        // [0 => 1, 2 => 3]
print_r(array_intersect([1, 2, 3, 4], [2, 4, 6])); // [1 => 2, 3 => 4]
print_r(array_unique([3, 1, 3, 2, 1]));           // [0 => 3, 1 => 1, 3 => 2]
print_r(array_reverse([1, 2, 3]));                // [3, 2, 1]
print_r(array_flip(['a' => 1, 'b' => 2]));        // [1 => a, 2 => b]

// Transformar: array_map, array_filter, array_reduce (con funciones flecha)
$precios = [10, 25.5, 100];
print_r(array_map(fn($p) => $p * 1.21, $precios));            // [12.1, 30.855, 121]
print_r(array_values(array_filter($precios, fn($p) => $p >= 25)));   // [25.5, 100]
echo array_reduce($precios, fn($acum, $p) => $acum + $p, 0), "\n";  // 135.5

// Cadenas ↔ arrays
echo implode(", ", ['PHP', 'SQL', 'HTML']), "\n";      // PHP, SQL, HTML
print_r(explode(" ", "Desarrollo web en entorno servidor", 3));   // [Desarrollo, web, en entorno servidor]
print_r(str_split("abcdef", 2));                       // [ab, cd, ef]
