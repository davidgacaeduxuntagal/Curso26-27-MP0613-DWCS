<?php
/*
 * ej1_5_comparaciones.php — Comparaciones (== y ===), nave espacial y operadores de PHP 7 y 8
 * ENLACE: https://www.php.net/manual/es/language.operators.comparison.php
 * ENLACE: https://www.php.net/manual/es/types.comparisons.php
 */
// == compara el valor (convirtiendo tipos si hace falta); === exige el mismo valor Y el mismo tipo
var_dump(5 == "5", 5 === "5");          // bool(true) bool(false)
var_dump("1e3" == "1000");              // bool(true)  (dos cadenas numéricas se comparan como números)
var_dump(null == false, null === false);   // bool(true) bool(false)
var_dump("abc" == 0);                   // bool(false) en PHP 8 (en PHP 7 era true)
var_dump("1" == "01", "10" == "1e1", 100 == "1e2");   // bool(true) bool(true) bool(true)
var_dump([1, 2] == [2 => 1], [0 => 1, 1 => 2] == [1 => 2, 0 => 1], [0 => 1, 1 => 2] === [1 => 2, 0 => 1]);
// bool(false) bool(true) bool(false)

// != y <> son iguales; !== es la negación de ===
var_dump(5 != "5", 5 !== "5");          // bool(false) bool(true)

// Nave espacial (PHP 7): -1, 0 o 1 según el primero sea menor, igual o mayor
var_dump(1 <=> 2, 2 <=> 2, "b" <=> "a");   // int(-1) int(0) int(1)

// Fusión de null (PHP 7): el primer operando si existe y no es null; si no, el segundo. No da avisos
$datos = ['nombre' => 'María', 'edad' => null];
echo $datos['nombre'] ?? 'anónimo', " | ", $datos['edad'] ?? 'sin edad', " | ", $datos['ciudad'] ?? 'sin ciudad', "\n";
// María | sin edad | sin ciudad

// ??= (PHP 7.4): asigna solo si la variable no existe o es null
$datos['ciudad'] ??= 'Vigo';
$datos['nombre'] ??= 'Otro nombre';
echo $datos['ciudad'], " ", $datos['nombre'], "\n";   // Vigo María

// Ternario y ternario corto ?: (el primer operando si es "verdadero"; si no, el segundo)
$unidades = 0;
echo $unidades > 0 ? "hay stock" : "agotado", "\n";   // agotado
echo $unidades ?: "ninguna", "\n";                    // ninguna  (0 es "falso")
echo $unidades ?? "ninguna", "\n";                    // 0        (0 no es null)

// Operadores lógicos: && y || cortocircuitan; and / or tienen MENOS prioridad que =
$a = true && false;      // $a = (true && false)  → false
$b = true and false;     // ($b = true) and false → $b vale true
var_dump($a, $b);        // bool(false) bool(true)
var_dump(true xor true, !empty(""));   // bool(false) bool(false)

// Incremento: ++$a primero suma y luego devuelve; $a++ devuelve y luego suma
$n = 5;
echo $n++ + ++$n, "\n";  // 12  (5 + 7)
