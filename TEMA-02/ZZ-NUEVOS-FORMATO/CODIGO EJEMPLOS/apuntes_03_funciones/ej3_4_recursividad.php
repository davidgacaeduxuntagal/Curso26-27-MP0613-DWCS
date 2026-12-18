<?php
/*
 * ej3_4_recursividad.php — Funciones recursivas: factorial y torres de Hanói
 * ENLACE: https://www.php.net/manual/es/functions.user-defined.php
 *
 * Una función recursiva se llama a sí misma con un problema más pequeño, hasta llegar a un caso base que
 * se resuelve sin volver a llamarse.
 */
declare(strict_types=1);

// Versión iterativa (con un bucle)
function factorial1(int $n): int
{
    $resultado = 1;
    for ($i = 2; $i <= $n; $i++) {
        $resultado *= $i;
    }
    return $resultado;
}

// Versión recursiva: n! = n * (n-1)!  y  0! = 1 (caso base)
function factorial2(int $n): int
{
    return $n <= 1 ? 1 : $n * factorial2($n - 1);
}

foreach ([5, 7, 10, 20] as $n) {
    echo "$n! = ", factorial1($n), " = ", factorial2($n), "\n";
}
// 5! = 120 = 120
// 7! = 5040 = 5040
// 10! = 3628800 = 3628800
// 20! = 2432902008176640000 = 2432902008176640000  (21! ya no cabe en un int de 64 bits)

// Torres de Hanói: mover $n discos de $origen a $destino usando $auxiliar
function hanoi(int $n, string $origen, string $destino, string $auxiliar, int &$movimientos): void
{
    if ($n == 0) {
        return;                                              // caso base: no hay nada que mover
    }
    hanoi($n - 1, $origen, $auxiliar, $destino, $movimientos);   // aparta los n-1 de encima
    $movimientos++;
    echo "Mover el disco $n de $origen a $destino\n";
    hanoi($n - 1, $auxiliar, $destino, $origen, $movimientos);   // vuelve a ponerlos encima
}
$movimientos = 0;
hanoi(3, 'A', 'C', 'B', $movimientos);
echo "Total: $movimientos movimientos (2^3 - 1)\n";               // Total: 7 movimientos (2^3 - 1)
