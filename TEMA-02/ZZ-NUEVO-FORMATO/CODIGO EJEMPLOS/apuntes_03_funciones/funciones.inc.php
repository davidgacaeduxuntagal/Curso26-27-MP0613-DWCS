<?php
// funciones.inc.php: funciones para incluir en otros ficheros

/**
 * Indica si un número entero es primo.
 * Basta con probar divisores hasta la raíz cuadrada: si $num tuviera un divisor mayor, tendría otro menor.
 */
function esPrimo(int $num): bool
{
    if ($num < 2) {          // 0, 1 y los negativos no son primos
        return false;
    }
    for ($i = 2; $i * $i <= $num; $i++) {
        if ($num % $i == 0) {   // si encuentro un divisor distinto de 1 y de $num, no es primo
            return false;
        }
    }
    return true;
}
// No es necesario cerrar el script
