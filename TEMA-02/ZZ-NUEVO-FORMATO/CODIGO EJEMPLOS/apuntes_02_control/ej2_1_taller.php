<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Taller</title>
</head>
<body style="background: azure">
<h3 style="text-align: center; font-weight: bold">Taller</h3>
<?php
$motor = 1;   // podemos dar los valores 2, 3, 4 o probar uno no válido

// 1.- Con if elseif else ---------------------------------------------
if ($motor == 1) {
    echo "El motor es de gasolina<br>";
} elseif ($motor == 2) {
    echo "El motor es diésel<br>";
} elseif ($motor == 3) {
    echo "El motor es de una motocicleta<br>";
} elseif ($motor == 4) {
    echo "El motor es eléctrico<br>";
} else {
    echo "Error, el tipo de motor NO es válido<br>";
}

// 2.- Con switch -----------------------------------------------------
switch ($motor) {
    case 1:
        echo "El motor es de gasolina<br>";
        break;
    case 2:
        echo "El motor es diésel<br>";
        break;
    case 3:
        echo "El motor es de una motocicleta<br>";
        break;
    case 4:
        echo "El motor es eléctrico<br>";
        break;
    default:
        echo "Error, el tipo de motor NO es válido<br>";
}

// 3.- Con match (PHP 8.0): una expresión que devuelve el texto -------
$tipo = match ($motor) {
    1       => "de gasolina",
    2       => "diésel",
    3       => "de una motocicleta",
    4       => "eléctrico",
    default => null,
};
echo $tipo === null ? "Error, el tipo de motor NO es válido<br>" : "El motor es $tipo<br>";
?>
</body>
</html>
