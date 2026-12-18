<?php
/*
 * ej3_3_primos.php — Ejercicio resuelto: mostrar $cantidad números primos a partir de $inicio
 *
 * ENUNCIADO EJEMPLO: dados dos números enteros positivos, inicio y cantidad, muestra cantidad números primos
 * a partir de inicio. Si no se indica la cantidad, se muestran 10.
 */
declare(strict_types=1);
require_once __DIR__ . '/funciones.inc.php';   // incluimos el fichero con la función esPrimo

function mostrarPrimos(int $inicio, int $cantidad = 10): void
{
    $cont = 0;
    while ($cont < $cantidad) {
        if (esPrimo($inicio)) {
            echo '<strong>' . ++$cont . ' =></strong> ' . $inicio . "<br>\n";
        }
        $inicio++;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio Primos</title>
</head>
<body style="background: bisque">
<h3 style="text-align: center; font-weight: bold">Solución propuesta: ejercicio de los primos</h3>
<?php
$cantidad = 10;
$inicio = 1;
mostrarPrimos($inicio, $cantidad);
// Nos muestra los 10 primeros primos a partir del 1: 2, 3, 5, 7, 11, 13, 17, 19, 23 y 29
?>
</body>
</html>
