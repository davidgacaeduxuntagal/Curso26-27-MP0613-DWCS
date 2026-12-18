<?php
/*
 * ej4_1_foreach.php — Recorrer arrays con foreach
 * ENLACE: https://www.php.net/manual/es/control-structures.foreach.php
 */
$modulos = ["PR" => "Programación", "BD" => "Bases de datos", "DWCS" => "Desarrollo web en entorno servidor"];

// 1) Recorriendo solo los valores
foreach ($modulos as $modulo) {
    echo "Módulo: " . $modulo . "<br>\n";
}

// 2) Recorriendo las claves y los valores a la vez
foreach ($modulos as $codigo => $nombre) {
    echo "El código del módulo " . $nombre . " es " . $codigo . "<br>\n";
}

// 3) Por referencia (&) para modificar el array mientras se recorre
$precios = [10, 20, 30];
foreach ($precios as &$precio) {
    $precio *= 1.21;
}
unset($precio);                  // ¡importante! rompe la referencia con el último elemento
print_r($precios);               // [12.1, 24.2, 36.3]

// 4) Arrays de arrays, desestructurando cada elemento
$alumnos = [["Uxía", 8], ["Breixo", 6], ["Antía", 9]];
foreach ($alumnos as [$nombre, $nota]) {
    echo "$nombre: $nota\n";
}

// Una cadena NO se puede recorrer con foreach: se usa un for y $cadena[$i]
$palabra = "DWCS";
for ($i = 0; $i < strlen($palabra); $i++) {
    echo $palabra[$i], " ";      // D W C S
}
echo "\n";
// Con caracteres multibyte (tildes, eñes), mejor mb_str_split (PHP 7.4)
foreach (mb_str_split("Ñandú") as $letra) {
    echo $letra, "|";            // Ñ|a|n|d|ú|
}
echo "\n";
