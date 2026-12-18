<?php
/*
 * ej3_2_no_condicional.php — Función que NO está definida condicionalmente
 * PHP la registra al compilar el fichero, así que se puede llamar antes de su definición.
 */
$iva = true;
$precio = 10;
if ($iva) {
    // podemos hacer uso de la función antes de implementarla
    precioConIva();      // El precio con IVA es 12.1
}

function precioConIva(): void
{
    $precio = $GLOBALS['precio'];
    $precioIva = $precio * 1.21;
    echo "El precio con IVA es " . $precioIva . "\n";
}
