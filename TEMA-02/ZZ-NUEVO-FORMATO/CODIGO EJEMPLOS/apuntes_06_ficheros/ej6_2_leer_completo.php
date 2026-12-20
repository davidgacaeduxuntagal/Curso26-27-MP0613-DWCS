<?php
/*
 * ej6_2_leer_completo.php — Leer un fichero de una vez: file_get_contents, file, fread, readfile, parse_ini_file
 * ENLACE: https://www.php.net/manual/es/function.file-get-contents.php
 * ENLACE: https://www.php.net/manual/es/function.file.php
 * ENLACE: https://www.php.net/manual/es/function.parse-ini-file.php
 */
$ruta = __DIR__ . '/datos/notas.txt';

// Todo el contenido en una cadena
$texto = file_get_contents($ruta);
echo strlen($texto), " bytes, ", substr_count($texto, "\n"), " líneas\n";   // 72 bytes, 3 líneas

// Cada línea en un elemento de un array (sin los saltos de línea y sin las líneas vacías)
$lineas = file($ruta, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
echo count($lineas), " → ", $lineas[1], "\n";                              // 3 → Segunda línea: PHP

// fread lee el número de bytes que le digamos (con filesize, todo el fichero)
$fp = fopen($ruta, 'r');
echo fread($fp, 7), "\n";                                                    // Primera
fclose($fp);
echo filesize($ruta), "\n";                                                  // 72 (bytes: cada í ocupa 2)

// readfile envía el fichero directamente a la salida (útil para descargas) y devuelve los bytes
$bytes = readfile($ruta);
echo "readfile ha enviado $bytes bytes\n";                                   // readfile ha enviado 72 bytes

// Ficheros de configuración .ini: con secciones (true) y con tipos (INI_SCANNER_TYPED)
$config = parse_ini_file(__DIR__ . '/datos/config.ini', true, INI_SCANNER_TYPED);
echo $config['aplicacion']['nombre'], " ", $config['base_datos']['puerto'], "\n";   // Tienda BK 3306
var_dump($config['aplicacion']['mantenimiento'], $config['aplicacion']['version']);   // bool(false) float(2.1)

// Leer un fichero que no existe: Warning y false. Comprueba antes con is_readable (o file_exists)
$otro = __DIR__ . '/datos/no_existe.txt';
if (!is_readable($otro)) {
    echo "No se puede leer ", basename($otro), "\n";                          // No se puede leer no_existe.txt
}
