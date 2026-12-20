<?php
/*
 * ej7_2_decodificar.php — Pasar de JSON a datos de PHP con json_decode (y validar con json_validate)
 * ENLACE: https://www.php.net/manual/es/function.json-decode.php
 * ENLACE: https://www.php.net/manual/es/function.json-validate.php
 */
$json = '{"ciclo": "DAW", "curso": 2, "modulos": [{"codigo": "DWCS", "horas": 160}, {"codigo": "DIW", "horas": 120}]}';

// Por defecto, los objetos JSON se convierten en objetos stdClass (se accede con ->)
$obj = json_decode($json);
echo $obj->ciclo, " ", $obj->modulos[0]->codigo, "\n";        // DAW DWCS
echo get_debug_type($obj), "\n";                                // stdClass

// Con el segundo parámetro a true se convierten en arrays asociativos (lo más cómodo)
$datos = json_decode($json, true);
echo $datos['ciclo'], " ", $datos['modulos'][1]['codigo'], "\n";   // DAW DIW
$total = array_sum(array_column($datos['modulos'], 'horas'));
echo "Horas totales: $total\n";                                  // Horas totales: 280

// Los valores sueltos también son JSON válido
var_dump(json_decode('3'), json_decode('"texto"'), json_decode('true'));   // int(3) string(5) "texto" bool(true)

// Errores: devuelve null... pero null también es un JSON válido ("null"). Mejor JSON_THROW_ON_ERROR
var_dump(json_decode("{'ciclo': 'DAW'}"));                     // NULL (en JSON las comillas son dobles)
echo json_last_error(), " ", json_last_error_msg(), "\n";        // 4 Syntax error
try {
    $datos = json_decode('{"ciclo": "DAW",}', true, 512, JSON_THROW_ON_ERROR);   // ¡coma final!
} catch (JsonException $e) {
    echo "JsonException: ", $e->getMessage(), "\n";              // JsonException: Syntax error
}

// json_validate (PHP 8.3) solo comprueba si el texto es JSON válido, sin crear los datos
if (function_exists('json_validate')) {
    var_dump(json_validate('{"a": 1}'), json_validate('{a: 1}'));   // bool(true) bool(false)
} else {
    echo "json_validate necesita PHP 8.3\n";
}

// Profundidad máxima (tercer parámetro): por defecto 512 niveles de anidamiento
var_dump(json_decode('[[1]]', true, 1));                         // NULL (necesita 2 niveles)
