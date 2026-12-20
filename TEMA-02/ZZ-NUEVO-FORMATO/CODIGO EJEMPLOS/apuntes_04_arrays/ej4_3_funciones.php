<?php
/*
 * ej4_3_funciones.php — Funciones para trabajar con arrays (1): añadir, quitar, contar y buscar
 * ENLACE: https://www.php.net/manual/es/ref.array.php
 */
// array() / [] crean un array; sin claves, numérico con base 0
$a = array();                      // array vacío (o [])
$modulos = ["Programación", "Bases de datos", "Desarrollo web en entorno servidor"];

// unset elimina un elemento: las claves dejan de ser consecutivas
unset($modulos[0]);
print_r($modulos);                 // [1 => Bases de datos, 2 => Desarrollo web en entorno servidor]
// array_values devuelve un array nuevo con claves consecutivas desde 0
$modulos = array_values($modulos);
print_r($modulos);                 // [0 => Bases de datos, 1 => Desarrollo web en entorno servidor]

var_dump(is_array($modulos), count($modulos));   // bool(true) int(2)
var_dump(array_is_list($modulos), array_is_list([1 => 'a']));   // bool(true) bool(false)   (PHP 8.1)

// Buscar un valor
$modulos = ["Programación", "Bases de datos", "Desarrollo web en entorno servidor"];
$modulo = "Bases de datos";
if (in_array($modulo, $modulos)) {
    echo "Existe el módulo de nombre $modulo\n";
}
var_dump(array_search("Bases de datos", $modulos));   // int(1): devuelve la CLAVE
var_dump(array_search("Programación", $modulos));     // int(0): ¡0 no es false! compara con ===
if (array_search("Programación", $modulos) !== false) {
    echo "Programación está en el array\n";
}
// Con el tercer parámetro a true la búsqueda es estricta (compara también el tipo)
var_dump(in_array("1", [1, 2, 3]), in_array("1", [1, 2, 3], true));   // bool(true) bool(false)

// Buscar una clave
$notas = ["Uxía" => 8, "Breixo" => null];
var_dump(array_key_exists("Breixo", $notas), isset($notas["Breixo"]));   // bool(true) bool(false)

// Añadir y quitar por los extremos
$pila = [1, 2];
array_push($pila, 3, 4);           // al final (= $pila[] = 3; $pila[] = 4;)
array_unshift($pila, 0);           // al principio
echo array_pop($pila), " ", array_shift($pila), "\n";   // 4 0
print_r($pila);                    // [1, 2, 3]

// Claves y valores, rangos, sumas
$precios = ["teclado" => 25, "ratón" => 12, "monitor" => 190];
print_r(array_keys($precios));     // [teclado, ratón, monitor]
echo array_sum($precios), " ", max($precios), " ", min($precios), "\n";   // 227 190 12
print_r(range(0, 10, 5));          // [0, 5, 10]
print_r(array_fill_keys(['a', 'b'], 0));   // [a => 0, b => 0]
print_r(array_combine(['x', 'y'], [10, 20]));   // [x => 10, y => 20]
