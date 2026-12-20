<?php
/*
 * ej1_2_cadenas.php — Comillas simples y dobles, secuencias de escape, concatenación, heredoc y nowdoc
 * ENLACE: https://www.php.net/manual/es/language.types.string.php
 */
$modulo = "DWCS";

// Comillas dobles: las variables se sustituyen por su valor
print "<p>Módulo: $modulo</p>\n";                    // <p>Módulo: DWCS</p>
// Comillas simples: no se sustituye nada
print '<p>Módulo: $modulo</p>' . "\n";               // <p>Módulo: $modulo</p>
// Con llaves PHP sabe dónde acaba el nombre de la variable
print "<p>Módulo: {$modulo}s</p>\n";                 // <p>Módulo: DWCSs</p>

$alumno = ['nombre' => 'Uxía', 'nota' => 9];
echo "Nota de {$alumno['nombre']}: {$alumno['nota']}\n";   // Nota de Uxía: 9
echo "Nota de $alumno[nombre]\n";                    // Nota de Uxía (forma simple: clave SIN comillas)

// Secuencias de escape
echo 'Comilla simple: \' y barra: \\', "\n";          // Comilla simple: ' y barra: \
echo "Comilla doble: \" dólar: \$modulo tabulador:\tfin\n";   // Comilla doble: " dólar: $modulo tabulador:	fin
echo "En dobles, \\' no es escape: \'\n";            // En dobles, \' no es escape: \'
echo "Unicode: \u{1F418} \u{00F1}\n";               // Unicode: 🐘 ñ

// Operadores de cadena
$a = "Módulo ";
$b = $a . "DWCS";      // ahora $b contiene "Módulo DWCS"
$a .= "DWCS";          // ahora $a también contiene "Módulo DWCS"
var_dump($a === $b);   // bool(true)

// heredoc: se procesa como unas comillas dobles. Desde PHP 7.3 la marca de cierre puede ir sangrada:
// se quita esa misma sangría a todas las líneas
$ciclo = "DAW";
$texto = <<<MICADENA
    Desarrollo de Aplicaciones Web ($ciclo)<br>
    Desarrollo Web en Entorno Servidor ($modulo)
    MICADENA;
print $texto . "\n";
// Desarrollo de Aplicaciones Web (DAW)<br>
// Desarrollo Web en Entorno Servidor (DWCS)

// nowdoc: identificador entre comillas simples, sin ninguna sustitución
$plantilla = <<<'MICADENA'
    Aquí $modulo no se sustituye y \n tampoco es un salto de línea
    MICADENA;
print $plantilla . "\n";   // Aquí $modulo no se sustituye y \n tampoco es un salto de línea
