<?php
/*
 * ej2_2_bucles.php — while, do-while, for, break y continue
 * ENLACE: https://www.php.net/manual/es/control-structures.while.php
 * ENLACE: https://www.php.net/manual/es/control-structures.do.while.php
 * ENLACE: https://www.php.net/manual/es/control-structures.for.php
 */
// while: la condición se evalúa ANTES de cada vuelta
$a = 1;
while ($a < 8) {
    $a += 3;
}
echo $a, "\n";   // el valor obtenido es 10

// do-while: la condición se evalúa al FINAL, así que el cuerpo se ejecuta al menos una vez
$a = 5;
do {
    $a -= 3;
} while ($a > 10);
print $a . "\n"; // el bucle se ejecuta una sola vez, con lo que el valor obtenido es 2

// for (inicialización; condición; actualización)
for ($a = 5; $a < 10; $a += 3) {
    print $a . "\n";   // se muestran los valores 5 y 8
}

// Las expresiones del for pueden tener varias partes separadas por comas
for ($i = 0, $j = 10; $i < $j; $i += 3, $j -= 3) {
    echo "$i-$j ";      // 0-10 3-7
}
echo "\n";

// continue salta a la siguiente vuelta; break sale del bucle
for ($i = 1; $i <= 10; $i++) {
    if ($i % 2 == 0) {
        continue;       // los pares no se muestran
    }
    if ($i > 7) {
        break;          // a partir de 8 se termina
    }
    echo $i, " ";       // 1 3 5 7
}
echo "\n";

// break 2 sale de dos bucles anidados: buscamos la primera pareja cuyo producto es 24
for ($x = 1; $x <= 9; $x++) {
    for ($y = $x; $y <= 9; $y++) {
        if ($x * $y == 24) {
            echo "Primera pareja con producto 24: $x x $y\n";   // Primera pareja con producto 24: 3 x 8
            break 2;
        }
    }
}

// Tabla de multiplicar en HTML con bucles anidados
echo "<table border='1'>\n";
for ($fila = 1; $fila <= 3; $fila++) {
    echo "<tr>";
    for ($col = 1; $col <= 3; $col++) {
        echo "<td>" . $fila * $col . "</td>";
    }
    echo "</tr>\n";
}
echo "</table>\n";
// <tr><td>1</td><td>2</td><td>3</td></tr>
// <tr><td>2</td><td>4</td><td>6</td></tr>
// <tr><td>3</td><td>6</td><td>9</td></tr>

// Recorrer una cadena letra a letra: while, porque puede estar vacía (un do-while fallaría con "")
$texto = "PHP";
$i = 0;
while ($i < strlen($texto)) {
    echo $texto[$i], ".";   // P.H.P.
    $i++;
}
echo "\n";
