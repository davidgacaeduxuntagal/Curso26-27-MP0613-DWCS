<?php
/*
 * ej3_3_tipos.php — Declaraciones de tipo, modo estricto, argumentos con nombre y variádicos
 * ENLACE: https://www.php.net/manual/es/language.types.declarations.php
 * ENLACE: https://www.php.net/manual/es/functions.arguments.php#functions.named-arguments
 */
declare(strict_types=1);   // tiene que ser la PRIMERA sentencia del fichero

// Con :float indicamos el tipo de dato que devuelve
function precioConIva(float $precio, float $iva = 0.21): float
{
    return $precio * (1 + $iva);
}
echo precioConIva(10), "\n";                // 12.1 (de int a float se convierte incluso en modo estricto)

// Con strict_types=1, pasar una cadena donde se espera un float lanza TypeError (sin él, "10" se convertiría)
try {
    echo precioConIva("10"), "\n";
} catch (TypeError $e) {
    echo "TypeError: ", $e->getMessage(), "\n";
    // TypeError: precioConIva(): Argument #1 ($precio) must be of type float, string given, called in ...
}

// Tipos que admiten null (?tipo), uniones (int|float, PHP 8.0), void, mixed...
function describir(?string $nombre, int|float $nota): string
{
    return ($nombre ?? "Anónimo") . " tiene un " . $nota;
}
echo describir(null, 7.5), "\n";            // Anónimo tiene un 7.5

function mostrar(string $texto): void       // void: no devuelve nada
{
    echo $texto, "\n";
}
mostrar("Una función void");                // Una función void

// Argumentos con nombre (PHP 8.0): se pueden pasar en cualquier orden y saltar los opcionales
function crearEnlace(string $url, string $texto = "", bool $nuevaVentana = false): string
{
    $texto = $texto ?: $url;
    $destino = $nuevaVentana ? ' target="_blank"' : '';
    return "<a href=\"$url\"$destino>$texto</a>";
}
echo crearEnlace("https://www.php.net", nuevaVentana: true), "\n";
// <a href="https://www.php.net" target="_blank">https://www.php.net</a>
echo htmlspecialchars("<p>", double_encode: false), "\n";   // &lt;p&gt;  (también con funciones de PHP)

// Función variádica: ...$numeros recoge todos los argumentos que sobren en un array
function sumar(int ...$numeros): int
{
    return array_sum($numeros);
}
echo sumar(1, 2, 3, 4), "\n";               // 10
$lista = [5, 10, 15];
echo sumar(...$lista), "\n";                // 30 (operador de propagación: el array pasa como argumentos)

// Los parámetros opcionales deben ir al final. function f($a = 1, $b) {} es obsoleto desde PHP 8.0:
// $a deja de ser opcional y PHP avisa con un Deprecated
