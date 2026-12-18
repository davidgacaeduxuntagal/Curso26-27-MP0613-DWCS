<?php
/*
 * ej1_3_isset_empty.php — isset, empty, is_null y unset
 * ENLACE: https://www.php.net/manual/es/function.isset.php
 * ENLACE: https://www.php.net/manual/es/function.empty.php
 * ENLACE: https://www.php.net/manual/es/function.unset.php
 *
 * ENUNCIADO EJEMPLO: tabla con lo que devuelven isset, empty e is_null para distintos valores.
 */
$a = "3.1416";
if (isset($a)) {        // la variable $a está definida y no es null
    unset($a);          // ahora ya no está definida
}
var_dump(isset($a));    // bool(false)

$valores = ['""' => "", '"0"' => "0", '"0.0"' => "0.0", '0' => 0, '" "' => " ", 'null' => null,
            '[]' => [], 'false' => false, '"hola"' => "hola"];
printf("%-7s %-6s %-6s %-6s\n", "valor", "isset", "empty", "is_null");
foreach ($valores as $texto => $v) {
    printf("%-7s %-6s %-6s %-6s\n", $texto,
        var_export(isset($v), true), var_export(empty($v), true), var_export(is_null($v), true));
}
// valor   isset  empty  is_null
// ""      true   true   false
// "0"     true   true   false
// "0.0"   true   false  false
// 0       true   true   false
// " "     true   false  false
// null    false  true   true
// []      true   true   false
// false   true   true   false
// "hola"  true   false  false

// isset y empty no dan avisos con variables o índices que no existen; is_null sí
var_dump(isset($noExiste), empty($noExiste), isset($valores['otra']));   // bool(false) bool(true) bool(false)
