<?php
/*
 * ej6_4_csv.php — Ficheros CSV con fgetcsv y fputcsv
 * ENLACE: https://www.php.net/manual/es/function.fgetcsv.php
 * ENLACE: https://www.php.net/manual/es/function.fputcsv.php
 *
 * Desde PHP 8.4 hay que indicar el parámetro $escape (si no, aviso Deprecated). Lo recomendado es
 * escape: "" (sin carácter de escape: las comillas dentro de un campo se duplican, como en el estándar CSV).
 */
$ruta = __DIR__ . '/datos/alumnos.csv';

$fp = fopen($ruta, 'r');
$cabecera = fgetcsv($fp, separator: ';', escape: '');          // primera fila: los nombres de las columnas
$alumnos = [];
while (($fila = fgetcsv($fp, separator: ';', escape: '')) !== false) {
    $alumnos[] = array_combine($cabecera, $fila);               // ['nombre' => ..., 'ciclo' => ..., 'nota' => ...]
}
fclose($fp);
foreach ($alumnos as $a) {
    printf("%-18s %s %5.2f\n", $a['nombre'], $a['ciclo'], (float) $a['nota']);
}
// Uxía              DAW  8.50     (printf cuenta bytes: cada í "ocupa" 2 y descuadra la columna)
// Breixo             DAM  6.00
// Antía, la de Vigo DAW  9.25

// Escribir: fputcsv pone comillas cuando hace falta (separador, comillas o saltos de línea en el campo)
$salida = __DIR__ . '/datos/aprobados.csv';
$fp = fopen($salida, 'w');
fputcsv($fp, ['nombre', 'nota'], ';', '"', '');
foreach ($alumnos as $a) {
    if ((float) $a['nota'] >= 7) {
        fputcsv($fp, [$a['nombre'], $a['nota']], ';', '"', '');
    }
}
fputcsv($fp, ['Dice "hola"', '7'], ';', '"', '');
fclose($fp);
echo file_get_contents($salida);
// nombre;nota
// Uxía;8.5
// "Antía, la de Vigo";9.25
// "Dice ""hola""";7

// str_getcsv parte una sola línea
print_r(str_getcsv('a;"b;c";d', ';', '"', ''));   // [a, b;c, d]
unlink($salida);
