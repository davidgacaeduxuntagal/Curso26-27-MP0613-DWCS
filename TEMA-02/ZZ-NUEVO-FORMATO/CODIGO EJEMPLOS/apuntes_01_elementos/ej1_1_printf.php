<?php
/*
 * ej1_1_printf.php — Salida con formato: printf, sprintf y number_format
 * ENLACE: https://www.php.net/manual/es/function.sprintf.php
 */
$ciclo  = "DAW";
$modulo = "DWCS";
print "<p>";
printf("%s es un módulo de %d.º curso de %s", $modulo, 2, $ciclo);   // DWCS es un módulo de 2.º curso de DAW
print "</p>\n";

// Especificadores de tipo
printf("[%b] [%o] [%x] [%X] [%c]\n", 10, 10, 255, 255, 65);           // [1010] [12] [ff] [FF] [A]
printf("[%e] [%.2E] [%g]\n", 1234.5, 1234.5, 0.00001234);              // [1.234500e+3] [1.23E+3] [1.234e-5]
printf("[%5d] [%-5d] [%05d] [%+d] [%+d]\n", 42, 42, 42, 42, -42);       // [   42] [42   ] [00042] [+42] [-42]
printf("[%'*8s] [%-8s] [%.3s]\n", "PHP", "PHP", "Rodeira");              // [*****PHP] [PHP     ] [Rod]
printf("[%6.2f] [%06.2f] [%.0f]\n", 3.14159, 3.14159, 7.8);             // [  3.14] [003.14] [8]
printf("El IVA es del %d%%\n", 21);                                     // El IVA es del 21%
printf("%2\$s tiene %1\$d alumnos y %2\$s es de Vigo\n", 25, "Rodeira");  // Rodeira tiene 25 alumnos y Rodeira es de Vigo

// El número π con signo y solo dos decimales
printf("El número PI vale %+.2f\n", 3.1416);                            // El número PI vale +3.14

// sprintf hace lo mismo, pero devuelve la cadena en lugar de mostrarla
$txt_pi = sprintf("El número PI vale %+.2f", 3.1416);
echo $txt_pi, " (", strlen($txt_pi), " bytes)\n";               // El número PI vale +3.14 (24 bytes: la ú ocupa 2)

// Para mostrar cantidades "a la española" (separador de miles y coma decimal): number_format
echo number_format(1234567.891, 2, ',', '.'), " €\n";                   // 1.234.567,89 €
echo number_format(0.5), "\n";                                          // 1 (redondea, sin decimales)
