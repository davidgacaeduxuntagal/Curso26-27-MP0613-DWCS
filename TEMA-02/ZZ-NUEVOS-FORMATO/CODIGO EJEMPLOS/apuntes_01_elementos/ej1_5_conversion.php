<?php
/*
 * ej1_5_conversion.php — Conversión de tipos: automática (coerción) y explícita (casting)
 * ENLACE: https://www.php.net/manual/es/language.types.type-juggling.php
 * ENLACE: https://www.php.net/manual/es/language.types.numeric-strings.php
 */
// Conversión automática: el operador decide el tipo
var_dump("5" + 3);          // int(8)          (+ es aritmético: "5" pasa a número)
var_dump("5" . 3);          // string(2) "53"  (. concatena: 3 pasa a cadena)
var_dump("1.5" + 1);        // float(2.5)
var_dump(10 / 4);           // float(2.5)      (la división / puede dar float)
var_dump(10 / 5);           // int(2)
var_dump(intdiv(10, 4), 10 % 4, 2 ** 10);   // int(2) int(2) int(1024)
var_dump(true + true);      // int(2)
var_dump(null + 5);         // int(5)

// Cadenas numéricas: desde PHP 8.0, "10 euros" + 1 funciona pero avisa, y "hola" + 1 lanza TypeError
var_dump(@("10 euros" + 1));   // int(11)  (sin la @: Warning: A non-numeric value...)
try {
    var_dump("hola" + 1);
} catch (TypeError $e) {
    echo "TypeError: ", $e->getMessage(), "\n";   // TypeError: Unsupported operand types: string + int
}

// Conversión explícita (casting)
var_dump((int) "12abc");    // int(12)   (el casting no avisa: toma los dígitos del principio)
var_dump((int) "abc");      // int(0)
var_dump((int) 7.99);       // int(7)    (trunca; para redondear: round)
var_dump(round(7.5), round(-7.5), round(3.14159, 2));   // float(8) float(-8) float(3.14)
var_dump((float) "3,5");    // float(3)  (¡la coma no es separador decimal!)
var_dump((string) 3.0);     // string(1) "3"
var_dump((bool) "0", (bool) "0.0", (bool) [], (bool) [0]);   // bool(false) bool(true) bool(false) bool(true)
var_dump((array) "hola");   // array(1) { [0]=> string(4) "hola" }
var_dump(intval("0x1A", 16), intval("101", 2), intval("042", 0));   // int(26) int(5) int(34)

// Comprobar antes de convertir: is_numeric y filter_var
var_dump(is_numeric("1e3"), is_numeric(" 12"), is_numeric("12 "), is_numeric("12a"));
// bool(true) bool(true) bool(true) bool(false)
var_dump(filter_var("42", FILTER_VALIDATE_INT), filter_var("4.2", FILTER_VALIDATE_INT));   // int(42) bool(false)

// Literales numéricos
var_dump(1_000_000, 0x1F, 0b101, 0o17, 017, 1.5e3);
// int(1000000) int(31) int(5) int(15) int(15) float(1500)

// Los float tienen precisión limitada
var_dump(0.1 + 0.2 == 0.3);                 // bool(false)
var_dump(abs((0.1 + 0.2) - 0.3) < PHP_FLOAT_EPSILON);   // bool(true)
var_dump(fdiv(1, 0), is_nan(fdiv(0, 0)));   // float(INF) bool(true)  (1 / 0 lanza DivisionByZeroError)
