<?php
/*
 * ej1_3_tipos.php — Comprobar y cambiar el tipo de una variable
 * ENLACE: https://www.php.net/manual/es/function.gettype.php
 * ENLACE: https://www.php.net/manual/es/function.get-debug-type.php
 * ENLACE: https://www.php.net/manual/es/function.settype.php
 */
$a = $b = "3.1416";     // asignamos a las dos variables la misma cadena de texto
settype($b, "float");   // y cambiamos $b a tipo float
print "\$a vale $a y es de tipo " . gettype($a) . "\n";   // $a vale 3.1416 y es de tipo string
print "\$b vale $b y es de tipo " . gettype($b) . "\n";   // $b vale 3.1416 y es de tipo double

// gettype devuelve "double" para los float por motivos históricos. get_debug_type (PHP 8.0) usa los
// mismos nombres que las declaraciones de tipo
echo get_debug_type($b), " ", get_debug_type(10), " ", get_debug_type(true), " ", get_debug_type(null), "\n";
// float int bool null

// var_dump muestra el tipo y el valor (y la longitud en bytes de las cadenas)
var_dump($a, $b, 7, false, null);
// string(6) "3.1416"
// float(3.1416)
// int(7)
// bool(false)
// NULL

// Funciones is_*: devuelven true si la variable es del tipo indicado
var_dump(is_string($a), is_float($b), is_int("7"), is_numeric("7"), is_numeric("7 años"));
// bool(true) bool(true) bool(false) bool(true) bool(false)
var_dump(is_bool(0), is_null(null), is_array([]), is_scalar(3.5), is_iterable([1, 2]));
// bool(false) bool(true) bool(true) bool(true) bool(true)
