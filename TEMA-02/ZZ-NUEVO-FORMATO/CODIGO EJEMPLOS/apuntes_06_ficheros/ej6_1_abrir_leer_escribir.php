<?php
/*
 * ej6_1_abrir_leer_escribir.php — Abrir, leer, escribir y cerrar un fichero con fopen, fgets, fwrite y fclose
 * ENLACE: https://www.php.net/manual/es/function.fopen.php
 * ENLACE: https://www.php.net/manual/es/function.fgets.php
 * ENLACE: https://www.php.net/manual/es/function.fwrite.php
 */
$ruta = __DIR__ . '/datos/notas.txt';

// fopen devuelve un recurso (el "manejador" del fichero) o false si no puede abrirlo (y da un Warning)
$fp = fopen($ruta, 'r');
if ($fp === false) {
    exit("No se ha podido abrir el fichero\n");
}
// fgets lee una línea (con su salto de línea) o devuelve false al llegar al final
while (($linea = fgets($fp)) !== false) {
    echo "Leído: ", rtrim($linea), "\n";
}
var_dump(feof($fp));                   // bool(true): hemos llegado al final
fclose($fp);
// Leído: Primera línea del fichero
// Leído: Segunda línea: PHP
// Leído: Tercera línea: ficheros

// Escribir: 'w' crea el fichero o lo VACÍA si ya existe; 'a' añade al final; 'x' falla si ya existe
$salida = __DIR__ . '/datos/salida.txt';
$fp = fopen($salida, 'w');
$bytes = fwrite($fp, "Línea 1\n");     // devuelve el número de bytes escritos
fwrite($fp, "Línea 2\n");
fclose($fp);
echo "Escritos $bytes bytes en la primera línea\n";     // Escritos 9 bytes en la primera línea (la í ocupa 2)

$fp = fopen($salida, 'a');             // añadir al final sin borrar
fwrite($fp, "Línea 3 (añadida)\n");
fclose($fp);
echo file_get_contents($salida);       // Línea 1 / Línea 2 / Línea 3 (añadida)

// 'x' solo crea ficheros nuevos: si existe, fopen devuelve false (aquí ocultamos el Warning con @)
var_dump(@fopen($salida, 'x'));        // bool(false)

// El puntero del fichero: ftell dice dónde está; fseek lo mueve; rewind lo lleva al principio
$fp = fopen($salida, 'r');
fseek($fp, 9);                         // saltamos "Línea 1\n" (9 bytes)
echo fgets($fp);                       // Línea 2
echo ftell($fp), "\n";                 // 18
rewind($fp);
echo fgetc($fp), fgetc($fp), fgetc($fp), "\n";   // Lí  (¡fgetc lee BYTES! la í ocupa dos: tres lecturas)
fclose($fp);

unlink($salida);                       // borramos el fichero de prueba
var_dump(file_exists($salida));        // bool(false)
