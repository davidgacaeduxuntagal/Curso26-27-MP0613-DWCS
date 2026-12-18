<?php
/*
 * ej1_estilos.php — Programación estructurada (funciones) y orientada a objetos con la misma extensión
 * ENLACE: https://www.php.net/manual/es/class.datetime.php
 *
 * Muchas extensiones de PHP tienen las dos interfaces. Con mysqli sería:
 *   $con = mysqli_connect('localhost', 'gestor', 'secreto', 'proyecto');   // estructurada
 *   $con = new mysqli('localhost', 'gestor', 'secreto', 'proyecto');       // orientada a objetos
 * Aquí lo vemos con las fechas, que no necesitan un servidor de bases de datos.
 */
date_default_timezone_set('Europe/Madrid');

// #region estilos
// Utilizando programación estructurada: funciones que reciben el dato con el que trabajan
$fecha = date_create('2026-09-15');
date_modify($fecha, '+1 month');
echo date_format($fecha, 'd/m/Y'), "\n";      // 15/10/2026

// Utilizando POO: el objeto tiene los datos y los métodos que trabajan con ellos
$fecha = new DateTime('2026-09-15');
$fecha->modify('+1 month');
echo $fecha->format('d/m/Y'), "\n";           // 15/10/2026
// #endregion
