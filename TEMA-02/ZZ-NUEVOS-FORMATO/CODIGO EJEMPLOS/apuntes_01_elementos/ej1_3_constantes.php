<?php
/*
 * ej1_3_constantes.php — Constantes con define y const, y constantes predefinidas
 * ENLACE: https://www.php.net/manual/es/function.define.php
 * ENLACE: https://www.php.net/manual/es/language.constants.syntax.php
 */
define("IVA", 0.21);            // define es una función: se puede usar en cualquier sitio, también en un if
const MODULO = "DWCS";          // const es una palabra clave: en el nivel superior del fichero (o en una clase)
const TIENDAS = ["CENTRAL", "SUCURSAL1"];   // las constantes también pueden ser arrays

echo "El IVA general es del " . IVA * 100 . " %\n";   // El IVA general es del 21 %
echo "Módulo " . MODULO . ", tienda " . TIENDAS[0] . "\n";   // Módulo DWCS, tienda CENTRAL
var_dump(defined("IVA"), defined("PI"));              // bool(true) bool(false)
echo constant("MODULO"), "\n";                        // DWCS

// Una constante no se puede volver a definir: define devuelve false y da un aviso (Warning)
// define("IVA", 0.10);

// Desde PHP 8.0 los nombres de las constantes distinguen SIEMPRE mayúsculas y minúsculas: el tercer parámetro
// de define (que creaba constantes que no las distinguían) se ignora con un Warning. echo iva; lanzaría
// Error: Undefined constant "iva"

// Algunas constantes predefinidas
echo PHP_VERSION_ID >= 80200 ? "PHP 8.2 o superior\n" : "PHP antiguo\n";   // PHP 8.2 o superior
echo PHP_INT_MAX, " ", PHP_INT_SIZE, " ", M_PI, "\n";  // 9223372036854775807 8 3.1415926535898
echo "Línea " . __LINE__ . " del fichero " . basename(__FILE__) . "\n";   // Línea 26 del fichero ej1_3_constantes.php
