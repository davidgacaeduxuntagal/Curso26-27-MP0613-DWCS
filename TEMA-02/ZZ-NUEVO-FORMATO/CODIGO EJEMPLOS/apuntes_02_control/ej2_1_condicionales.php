<?php
/*
 * ej2_1_condicionales.php — if / elseif / else, switch y match
 * ENLACE: https://www.php.net/manual/es/control-structures.elseif.php
 * ENLACE: https://www.php.net/manual/es/control-structures.switch.php
 * ENLACE: https://www.php.net/manual/es/control-structures.match.php
 */
$a = 3;
$b = 7;

if ($a < $b) {
    print "a es menor que b\n";      // a es menor que b
} elseif ($a > $b) {
    print "a es mayor que b\n";
} else {
    print "a es igual a b\n";
}

// Sin llaves, el if solo afecta a la sentencia siguiente. Mejor ponerlas siempre
if ($a > 0)
    echo "a es positivo\n";          // a es positivo

$a = 1;
switch ($a) {
    case 0:
        print "a vale 0\n";
        break;
    case 1:
        print "a vale 1\n";          // a vale 1
        break;
    default:
        print "a no vale 0 ni 1\n";
}

// Sin break se siguen ejecutando los case siguientes; sirve para agrupar valores
$mes = 2;
switch ($mes) {
    case 4:
    case 6:
    case 9:
    case 11:
        $dias = 30;
        break;
    case 2:
        $dias = 28;
        break;
    default:
        $dias = 31;
}
echo "El mes $mes tiene $dias días\n";   // El mes 2 tiene 28 días

// switch compara con ==; match (PHP 8.0) compara con ===, devuelve un valor y no necesita break
$nota = 7;
$calificacion = match (true) {
    $nota < 5  => "Suspenso",
    $nota < 7  => "Aprobado",
    $nota < 9  => "Notable",
    default    => "Sobresaliente",
};
echo "Un $nota es un $calificacion\n";    // Un 7 es un Notable

$codigo = "1";
echo match ($codigo) {
    1, 2    => "entero 1 o 2",
    "1"     => "la cadena \"1\"",       // la que coincide (comparación estricta)
    default => "otro",
}, "\n";                                // la cadena "1"

// Si ninguna rama coincide y no hay default, match lanza UnhandledMatchError
try {
    echo match (99) { 1 => "uno", 2 => "dos" };
} catch (\UnhandledMatchError $e) {
    echo get_class($e), ": ", $e->getMessage(), "\n";   // UnhandledMatchError: Unhandled match case 99
}

// Operador ternario: una forma corta de if ... else que devuelve un valor
$edad = 17;
echo $edad >= 18 ? "mayor de edad" : "menor de edad", "\n";   // menor de edad
