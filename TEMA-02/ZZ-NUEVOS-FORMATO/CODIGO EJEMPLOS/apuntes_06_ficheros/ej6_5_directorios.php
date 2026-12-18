<?php
/*
 * ej6_5_directorios.php — Información de ficheros y funciones de directorios
 * ENLACE: https://www.php.net/manual/es/ref.filesystem.php
 * ENLACE: https://www.php.net/manual/es/function.scandir.php
 * ENLACE: https://www.php.net/manual/es/function.glob.php
 */
date_default_timezone_set('Europe/Madrid');
$ruta = __DIR__ . '/datos/notas.txt';

// Información de un fichero
var_dump(file_exists($ruta), is_file($ruta), is_dir(__DIR__ . '/datos'));   // bool(true) bool(true) bool(true)
echo filesize($ruta), " bytes, modificado el ", date('d/m/Y', filemtime($ruta)), "\n";
var_dump(is_readable($ruta), is_writable($ruta));                        // bool(true) bool(true)

// Partes de una ruta
echo basename($ruta), " | ", basename($ruta, '.txt'), "\n";               // notas.txt | notas
$partes = pathinfo('/var/www/html/fotos/playa.jpg');
echo $partes['dirname'], " | ", $partes['filename'], " | ", $partes['extension'], "\n";   // /var/www/html/fotos | playa | jpg
echo dirname('/var/www/html/index.php'), "\n";                            // /var/www/html

// Crear una carpeta (con subcarpetas: tercer parámetro true), copiar, renombrar y borrar
$carpeta = __DIR__ . '/datos/pruebas/2026';
if (!is_dir($carpeta)) {
    mkdir($carpeta, 0775, true);
}
copy($ruta, "$carpeta/copia.txt");
rename("$carpeta/copia.txt", "$carpeta/renombrada.txt");   // rename también sirve para mover
touch("$carpeta/vacio.txt");                                // crea un fichero vacío (o actualiza la fecha)

// Listar: scandir devuelve también . y ..; glob busca con comodines
print_r(array_values(array_diff(scandir($carpeta), ['.', '..'])));   // [renombrada.txt, vacio.txt]
print_r(array_map('basename', glob(__DIR__ . '/datos/*.{txt,csv}', GLOB_BRACE)));   // [notas.txt, alumnos.csv]

// Borrar: unlink para ficheros y rmdir para carpetas (que tienen que estar vacías)
foreach (glob("$carpeta/*") as $fichero) {
    unlink($fichero);
}
rmdir($carpeta);
rmdir(dirname($carpeta));
var_dump(is_dir(__DIR__ . '/datos/pruebas'));                // bool(false)

// La carpeta temporal del sistema y el directorio de trabajo
echo is_dir(sys_get_temp_dir()) ? "Hay carpeta temporal\n" : "", basename(getcwd()) !== '' ? "Hay directorio de trabajo\n" : "";
