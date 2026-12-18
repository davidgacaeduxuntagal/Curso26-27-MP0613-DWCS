<?php
/*
 * ej4_arrays.php — Crear arrays numéricos, asociativos y multidimensionales
 * ENLACE: https://www.php.net/manual/es/language.types.array.php
 */
// Array numérico (sintaxis larga con array() y corta con [ ], disponible desde PHP 5.4)
$modulos1 = array(0 => "Programación", 1 => "Bases de datos", 9 => "Desarrollo web en entorno servidor");
$modulos1 = [0 => "Programación", 1 => "Bases de datos", 9 => "Desarrollo web en entorno servidor"];
// Array asociativo
$modulos2 = ["PR" => "Programación", "BD" => "Bases de datos", "DWCS" => "Desarrollo web en entorno servidor"];

echo $modulos1[9], "\n";          // Desarrollo web en entorno servidor
echo $modulos2["DWCS"], "\n";     // Desarrollo web en entorno servidor

// print_r y var_dump muestran el contenido sin tener que recorrerlo
print_r($modulos2);
var_dump($modulos1);

// Array bidimensional: cada elemento es otro array
$ciclos = [
    "DAW" => ["PR" => "Programación", "BD" => "Bases de datos", "DWCS" => "Desarrollo web en entorno servidor"],
    "DAM" => ["PR" => "Programación", "BD" => "Bases de datos", "PMDM" => "Programación multimedia y dispositivos móviles"],
];
echo $ciclos["DAW"]["DWCS"], "\n";   // Desarrollo web en entorno servidor
echo count($ciclos), " ", count($ciclos, COUNT_RECURSIVE), "\n";   // 2 8

// No hace falta declarar el array ni su tamaño: basta con asignar valores
$modulos3[0] = "Programación";
$modulos3[1] = "Bases de datos";
// Si se omite la clave, se usa la mayor clave entera existente + 1 (o 0 si no hay ninguna)
$lista[] = "Programación";        // asignará la clave 0
$lista[] = "Bases de datos";      // asignará la clave 1
$lista[7] = "Desarrollo web en entorno servidor";   // asignamos la clave 7
$lista[] = "Desarrollo web en entorno cliente";      // asignará la clave 8
print_r($lista);

// Las claves pueden mezclarse: enteros y cadenas
$a[0] = 0;
$a[1] = "uno";
$a["tres"] = 3;
$a[] = 8;                         // clave 2: la mayor clave entera era 1
var_dump(array_keys($a));         // [0, 1, "tres", 2]

// Conversión de claves: "8" pasa a 8, true a 1, 1.7 a 1 (con aviso Deprecated desde 8.1), null a ""
$c = ["8" => "a", true => "b"];
var_dump(array_keys($c));         // [8, 1]

// Desestructuración: sacar los valores de un array a variables
[$primero, $segundo] = ["Carlos", "María"];
['nombre' => $nombre, 'edad' => $edad] = ['nombre' => 'Juan', 'edad' => 40];
echo "$primero, $segundo, $nombre ($edad)\n";   // Carlos, María, Juan (40)
[$x, $y] = [$segundo, $primero];  // intercambio de valores
echo "$x $y\n";                   // María Carlos
