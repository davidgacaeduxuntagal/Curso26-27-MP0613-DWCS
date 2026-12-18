<?php
/*
 * ej4_2_puntero.php — Recorrer un array con su puntero interno
 * ENLACE: https://www.php.net/manual/es/function.current.php
 * ENLACE: https://www.php.net/manual/es/function.key.php
 */
$modulos = ["PR" => "Programación", "BD" => "Bases de datos", "DWCS" => "Desarrollo web en entorno servidor"];

echo current($modulos), "\n";    // Programación (al crear el array, el puntero está en el primer elemento)
echo next($modulos), "\n";       // Bases de datos
echo key($modulos), "\n";        // BD
echo end($modulos), "\n";        // Desarrollo web en entorno servidor
echo prev($modulos), "\n";       // Bases de datos
echo reset($modulos), "\n";      // Programación
var_dump(prev($modulos));        // bool(false): nos hemos salido por el principio
var_dump(key($modulos));         // NULL: el puntero está fuera del array

// Recorrido completo. key() devuelve null cuando el puntero se sale del array, así que es la forma segura
// de saber si hemos terminado (current() devuelve false, que también podría ser un valor del array)
reset($modulos);
while (key($modulos) !== null) {
    echo "El código del módulo " . current($modulos) . " es " . key($modulos) . "\n";
    next($modulos);
}

// Con valores false el bucle "while ($v = current($a))" se pararía antes de tiempo
$respuestas = [true, false, true];
$cuenta = 0;
while (current($respuestas) !== false) {   // ¡MAL! se para en el segundo elemento
    $cuenta++;
    next($respuestas);
}
echo "Recorridos con current: $cuenta de ", count($respuestas), "\n";   // Recorridos con current: 1 de 3

// Primera y última clave sin mover el puntero (PHP 7.3)
echo array_key_first($modulos), " ", array_key_last($modulos), "\n";   // PR DWCS
