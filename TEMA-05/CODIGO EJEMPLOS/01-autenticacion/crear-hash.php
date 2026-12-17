<?php
/*
 * crear-hash.php — Calcula el hash de una contraseña para guardarlo en la tabla "usuarios".
 *
 * Desde la terminal:   php crear-hash.php MiContraseña
 * El resultado cambia en cada ejecución (la sal es aleatoria), pero password_verify() acepta cualquiera de ellos.
 */
declare(strict_types=1);

$clave = $argv[1] ?? 'secreto';
$hash = password_hash($clave, PASSWORD_DEFAULT);    // bcrypt; coste 10 hasta PHP 8.3 y 12 desde PHP 8.4
echo $hash, PHP_EOL;
var_dump(password_verify($clave, $hash));           // bool(true)
var_dump(password_verify('otra', $hash));           // bool(false)
var_dump(password_needs_rehash($hash, PASSWORD_DEFAULT, ['cost' => 12]));   // true si se calculó con otro coste
