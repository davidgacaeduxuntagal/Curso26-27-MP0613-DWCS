<?php
/*
 * ej1_3_1_date.php — Funciones de fecha y hora: time, date, mktime, strtotime, checkdate, getdate
 * ENLACE: https://www.php.net/manual/es/function.date.php
 * ENLACE: https://www.php.net/manual/es/function.mktime.php
 * ENLACE: https://www.php.net/manual/es/function.strtotime.php
 */
date_default_timezone_set('Europe/Madrid');    // zona horaria de la España peninsular

// Una marca de tiempo (timestamp) es el número de segundos desde el 1-1-1970 00:00:00 UTC
echo time(), "\n";                             // p. ej. 1797675600 (cambia cada segundo)

// mktime(hora, minuto, segundo, mes, día, año) crea una marca de tiempo
$examen = mktime(9, 30, 0, 6, 3, 2026);        // 3 de junio de 2026 a las 9:30
echo date("d/m/Y H:i", $examen), "\n";         // 03/06/2026 09:30
echo date("j-n-y, G:i", $examen), "\n";        // 3-6-26, 9:30
echo date("l, F jS", $examen), "\n";           // Wednesday, June 3rd
echo date("N w z t L", $examen), "\n";         // 3 3 153 30 0
echo date("D, d M Y H:i:s O", $examen), "\n";  // Wed, 03 Jun 2026 09:30:00 +0200
echo date("c", $examen), "\n";                 // 2026-06-03T09:30:00+02:00 (ISO 8601)
echo date("Y-m-d"), "\n";                      // la fecha de hoy, en el formato de MySQL
echo date('\H\o\y \e\s l'), "\n";              // Hoy es Friday: lo escapado con \ se copia tal cual
// (con comillas simples: entre comillas dobles, \e sería el carácter de escape ESC)

// strtotime convierte una descripción en inglés en una marca de tiempo
echo date("d/m/Y", strtotime("2026-06-03 +1 week")), "\n";   // 10/06/2026
echo date("d/m/Y", strtotime("last day of february 2028")), "\n";   // 29/02/2028

// checkdate(mes, día, año) comprueba si una fecha existe
var_dump(checkdate(2, 29, 2027), checkdate(2, 29, 2028));   // bool(false) bool(true)

// getdate devuelve un array con las partes de la fecha
$partes = getdate($examen);
echo $partes['mday'], "/", $partes['mon'], "/", $partes['year'], " (", $partes['weekday'], ")\n";
// 3/6/2026 (Wednesday)
