<?php
/*
 * ej3_2_ambito.php — Ámbito de las variables: locales, global y static
 * ENLACE: https://www.php.net/manual/es/language.variables.scope.php
 */
$contador = 100;

function sinGlobal(): void
{
    // $contador aquí es una variable LOCAL distinta de la de fuera, y no existe
    echo isset($contador) ? "existe\n" : "no existe dentro de la función\n";   // no existe dentro de la función
}

function conStatic(): int
{
    static $llamadas = 0;   // se inicializa una vez y conserva su valor entre llamadas
    return ++$llamadas;
}

sinGlobal();
conStatic();
conStatic();
echo "conStatic se ha llamado " . conStatic() . " veces\n";   // conStatic se ha llamado 3 veces
echo $contador, "\n";                                        // 100
