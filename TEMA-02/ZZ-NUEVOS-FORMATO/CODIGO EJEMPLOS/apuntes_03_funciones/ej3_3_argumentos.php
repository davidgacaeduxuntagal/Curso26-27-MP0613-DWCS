<?php
/*
 * ej3_3_argumentos.php — Argumentos, valor devuelto, valores por defecto y paso por referencia
 * ENLACE: https://www.php.net/manual/es/functions.arguments.php
 * ENLACE: https://www.php.net/manual/es/functions.returning-values.php
 */
// 1) Con un argumento y return
function precioConIva($precio)
{
    return $precio * 1.21;
}
$precio = 10;
$precioIva = precioConIva($precio);
echo "El precio con IVA es $precioIva\n";             // El precio con IVA es 12.1

// 2) Con un valor por defecto
function precioConIva2($precio, $iva = 0.21)
{
    return $precio * (1 + $iva);
}
echo "El precio con IVA es " . precioConIva2($precio) . "\n";        // 12.1 (toma $iva = 0.21)
echo "El precio con IVA es " . precioConIva2($precio, 0.10) . "\n";  // 11   (ahora $iva = 0.10)

// 3) Por referencia (&): la función modifica la variable que se le pasa
function aplicarIva(&$precio, $iva = 0.21)
{
    $precio *= (1 + $iva);
}
$precio = 10;
aplicarIva($precio);
echo "El precio con IVA es $precio\n";                 // El precio con IVA es 12.1

// Una función sin return devuelve null
function saludar($nombre)
{
    echo "Hola, $nombre\n";
}
var_dump(saludar("Carlos"));                           // Hola, Carlos  y después NULL

// return puede devolver varios valores dentro de un array, que se recogen con la desestructuración [...]
function dividir(int $dividendo, int $divisor): array
{
    return [intdiv($dividendo, $divisor), $dividendo % $divisor];
}
[$cociente, $resto] = dividir(17, 5);
echo "17 entre 5: cociente $cociente y resto $resto\n";   // 17 entre 5: cociente 3 y resto 2
