<?php
/*
 * ej7_1_codificar.php — Pasar datos de PHP a JSON con json_encode
 * ENLACE: https://www.php.net/manual/es/function.json-encode.php
 * ENLACE: https://www.php.net/manual/es/json.constants.php
 */
// Un array con claves 0, 1, 2... (una lista) se convierte en un array JSON [ ]
echo json_encode(["Programación", "Bases de datos"]), "\n";
// ["Programaci\u00f3n","Bases de datos"]

// Un array asociativo se convierte en un objeto JSON { }
$alumno = ['nombre' => 'Uxía', 'edad' => 19, 'nota' => 8.5, 'repetidor' => false, 'tutor' => null,
           'modulos' => ['DWCS', 'DIW'], 'web' => 'https://iesrodeira.es/'];
echo json_encode($alumno), "\n";
// {"nombre":"Ux\u00eda","edad":19,"nota":8.5,"repetidor":false,"tutor":null,"modulos":["DWCS","DIW"],"web":"https:\/\/iesrodeira.es\/"}

// Opciones (se combinan con |): sin escapar tildes ni barras, y con sangrías para leerlo
echo json_encode($alumno, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES), "\n";
// {
//     "nombre": "Uxía",
//     "edad": 19,
//     ...
//     "web": "https://iesrodeira.es/"
// }

// ¡Cuidado! Si las claves no son 0, 1, 2... consecutivas, la lista pasa a ser un objeto
$lista = ['a', 'b', 'c'];
unset($lista[1]);
echo json_encode($lista), "\n";                    // {"0":"a","2":"c"}
echo json_encode(array_values($lista)), "\n";      // ["a","c"]
echo json_encode([], JSON_FORCE_OBJECT), " ", json_encode([]), "\n";   // {} []

// Con decimales: 10.0 se escribe 10.0 solo con JSON_PRESERVE_ZERO_FRACTION
echo json_encode(['precio' => 10.0]), " ", json_encode(['precio' => 10.0], JSON_PRESERVE_ZERO_FRACTION), "\n";
// {"precio":10} {"precio":10.0}

// Errores: un texto que no es UTF-8 válido no se puede codificar. json_encode devuelve false...
$malo = "Coru\xF1a";                                // "Coruña" en ISO-8859-1, no en UTF-8
var_dump(json_encode($malo));                       // bool(false)
echo json_last_error_msg(), "\n";                   // Malformed UTF-8 characters, possibly incorrectly encoded
// ...salvo que se pida que lance una excepción (recomendado)
try {
    json_encode($malo, JSON_THROW_ON_ERROR);
} catch (JsonException $e) {
    echo "JsonException: ", $e->getMessage(), "\n";  // JsonException: Malformed UTF-8 characters, possibly incorrectly encoded
}
// o que sustituya los caracteres incorrectos
echo json_encode($malo, JSON_INVALID_UTF8_SUBSTITUTE | JSON_UNESCAPED_UNICODE), "\n";   // "Coru�a"
