<?php
/*
 * ej3_4_anonimas.php — Funciones anónimas (closures), funciones flecha y callables
 * ENLACE: https://www.php.net/manual/es/functions.anonymous.php
 * ENLACE: https://www.php.net/manual/es/functions.arrow.php
 */
// Una función anónima se guarda en una variable y se llama con ella
$doble = function (int $n): int {
    return $n * 2;
};                                          // ¡lleva punto y coma: es una asignación!
echo $doble(21), "\n";                      // 42

// Para usar variables de fuera hay que importarlas con use (se copian al crear la función)
$iva = 0.21;
$conIva = function (float $precio) use ($iva): float {
    return round($precio * (1 + $iva), 2);
};
echo $conIva(100), "\n";                    // 121

// Función flecha (PHP 7.4): una sola expresión, y ve las variables de fuera sin use
$conIva2 = fn(float $precio): float => round($precio * (1 + $iva), 2);
echo $conIva2(50), "\n";                    // 60.5

// Se usan mucho como argumento de otras funciones (callbacks)
$precios = [10, 25.5, 100];
print_r(array_map(fn($p) => $p * 2, $precios));                     // [20, 51, 200]
print_r(array_filter($precios, fn($p) => $p > 20));                  // [1 => 25.5, 2 => 100] (conserva las claves)
echo array_reduce($precios, fn($total, $p) => $total + $p, 0), "\n"; // 135.5

// El nombre de una función, en una cadena, también es un callable
print_r(array_map('strtoupper', ['php', 'sql']));                    // [PHP, SQL]
// Y desde PHP 8.1, la sintaxis callable de primera clase: nombre(...)
$mayusculas = strtoupper(...);
echo $mayusculas("dwcs"), "\n";                                      // DWCS

// Una función que recibe una función
function aplicarATodos(array $datos, callable $operacion): array
{
    $resultado = [];
    foreach ($datos as $clave => $valor) {
        $resultado[$clave] = $operacion($valor);
    }
    return $resultado;
}
echo implode(", ", aplicarATodos([1, 2, 3], $doble)), "\n";           // 2, 4, 6
