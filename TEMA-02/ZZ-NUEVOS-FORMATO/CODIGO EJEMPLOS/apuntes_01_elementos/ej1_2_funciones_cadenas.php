<?php
/*
 * ej1_2_funciones_cadenas.php — Funciones de cadenas más usadas
 * ENLACE: https://www.php.net/manual/es/ref.strings.php
 * ENLACE: https://www.php.net/manual/es/ref.mbstring.php
 */
$frase = "  Desarrollo web en entorno servidor  ";

echo "[" . trim($frase) . "]\n";                      // [Desarrollo web en entorno servidor]
echo strtoupper(trim($frase)), "\n";                  // DESARROLLO WEB EN ENTORNO SERVIDOR
echo ucfirst("rodeira"), " ", ucwords("ies de rodeira"), "\n";   // Rodeira Ies De Rodeira

// strlen cuenta BYTES; con tildes o eñes hay que usar las funciones mb_ (extensión mbstring)
$palabra = "Coruña";
echo strlen($palabra), " ", mb_strlen($palabra), "\n";    // 7 6
echo strtoupper("ñandú"), " | ", mb_strtoupper("ñandú"), "\n";   // ñANDú | ÑANDÚ

// Buscar y extraer
$correo = "carlos@bkprogramacion.es";
echo strpos($correo, "@"), "\n";                      // 6
echo substr($correo, 0, strpos($correo, "@")), "\n";  // carlos
echo substr($correo, -2), "\n";                       // es
var_dump(str_contains($correo, "@"));                 // bool(true)   (PHP 8.0)
var_dump(str_starts_with($correo, "carlos"));          // bool(true)   (PHP 8.0)
var_dump(str_ends_with($correo, ".com"));              // bool(false)  (PHP 8.0)

// ¡Cuidado! strpos devuelve 0 si lo encuentra al principio: compara con === false
if (strpos("hola", "h") === false) {
    echo "no está\n";
} else {
    echo "está en la posición " . strpos("hola", "h") . "\n";   // está en la posición 0
}

// Reemplazar, repetir, rellenar, invertir
echo str_replace("web", "WEB", "desarrollo web, servidor web"), "\n";   // desarrollo WEB, servidor WEB
echo str_repeat("=-", 5), "\n";                       // =-=-=-=-=-
echo str_pad("7", 3, "0", STR_PAD_LEFT), "\n";        // 007
echo strrev("PHP 8"), "\n";                           // 8 PHP

// Partir y unir
$partes = explode(";", "Carlos;María;Juan");
echo count($partes), " ", $partes[1], "\n";           // 3 María
echo implode(" - ", $partes), "\n";                   // Carlos - María - Juan

// Comparar
echo strcmp("a", "b"), " ", strcasecmp("HOLA", "hola"), "\n";   // -1 0

// Una cadena se puede tratar como un array de caracteres (de bytes)
$modulo = "DWCS";
echo $modulo[0], $modulo[-1], "\n";                   // DS
