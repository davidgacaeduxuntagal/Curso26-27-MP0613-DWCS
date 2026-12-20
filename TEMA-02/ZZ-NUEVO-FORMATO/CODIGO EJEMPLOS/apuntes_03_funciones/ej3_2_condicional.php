<?php
/*
 * ej3_2_condicional.php — Función definida condicionalmente
 * Su definición se procesa cuando se ejecuta el if, así que solo se puede llamar después.
 */
$iva = true;
$precio = 10;
// precioConIva();   // si quitas el comentario: Error: Call to undefined function precioConIva()
if ($iva) {
    function precioConIva(): void
    {
        global $precio;   // también podemos usar $precio = $GLOBALS['precio'];
        $precioIva = $precio * 1.21;
        echo "El precio con IVA es " . $precioIva . "\n";
    }
}
precioConIva();          // aquí ya no da error: El precio con IVA es 12.1
