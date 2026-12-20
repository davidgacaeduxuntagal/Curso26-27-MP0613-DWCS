<?php
/*
 * ej13_2_autoload_clasico.php — Carga automática sin espacios de nombres; varias funciones de autoload
 * ENLACE: https://www.php.net/manual/es/language.oop5.autoload.php
 *
 * Antes se incluía cada clase a mano:   require_once 'classes/User.php';
 * La función mágica __autoload() se eliminó en PHP 8.0: se usa spl_autoload_register().
 */
// #region varias
function miAutoloadUno(string $clase): void
{
    $fichero = __DIR__ . "/classes/$clase.php";       // clases del foro
    if (is_file($fichero)) {
        require $fichero;
    }
}
function miAutoloadDos(string $clase): void
{
    $fichero = __DIR__ . "/otrasClases/$clase.php";   // otra carpeta (aquí no existe)
    if (is_file($fichero)) {
        require $fichero;
    }
}
spl_autoload_register('miAutoloadUno');   // se registran por su nombre; PHP las prueba en orden
spl_autoload_register('miAutoloadDos');

$usuario = new User('carlos');            // se carga classes/User.php
$tema = new Topic('Dudas sobre clases');    // se carga classes/Topic.php
echo $usuario->nombre, " abre «", $tema->titulo, "»\n";   // carlos abre «Dudas sobre clases»
print_r(spl_autoload_functions());        // [miAutoloadUno, miAutoloadDos]
spl_autoload_unregister('miAutoloadDos');
echo count(spl_autoload_functions()), "\n";   // 1
// #endregion

// #region error
// Si ningún autoload encuentra la clase: Error
try {
    new Mensaje();
} catch (Error $e) {
    echo $e->getMessage(), "\n";          // Class "Mensaje" not found
}
// #endregion
