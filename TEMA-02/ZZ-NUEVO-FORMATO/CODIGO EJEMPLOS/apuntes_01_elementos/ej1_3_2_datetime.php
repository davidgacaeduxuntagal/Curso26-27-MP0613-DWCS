<?php
/*
 * ej1_3_2_datetime.php — La clase DateTime (y DateTimeImmutable, DateInterval y DatePeriod)
 * ENLACE: https://www.php.net/manual/es/class.datetime.php
 * ENLACE: https://www.php.net/manual/es/datetime.format.php
 * ENLACE: https://www.php.net/manual/es/datetime.formats.php
 */
date_default_timezone_set('Europe/Madrid');

// Ejemplo 1.- Crear una fecha a partir de una cadena con un formato conocido
$fechaMySql = "2026-12-31";
$objetoDateTime = date_create_from_format('Y-m-d', $fechaMySql);   // forma procedimental
$objetoDateTime = DateTime::createFromFormat('Y-m-d', $fechaMySql); // la misma, orientada a objetos
var_dump($objetoDateTime->format('d/m/Y'));                         // string(10) "31/12/2026"
// o más rápido, si la cadena está en un formato que PHP entiende
$fecha1 = new DateTime("2026-12-31");
echo $fecha1->format('d/m/Y H:i'), "\n";                            // 31/12/2026 00:00

// Ejemplo 2.- Pasar la fecha al formato que queramos y sacar la marca de tiempo (timestamp)
$miFecha = new DateTime();                                          // fecha y hora actuales
$fecha = date_format($miFecha, 'd/m/Y');                            // = $miFecha->format('d/m/Y')
var_dump(strlen($fecha));                                           // int(10)
$ahora = new DateTime();
echo "Timestamp: " . $ahora->getTimestamp() . "\n";                 // = date_timestamp_get($ahora)

// Ejemplo 3.- Las posibilidades son múltiples: formatos relativos (en inglés)
$hoy         = new DateTime("today");                               // hoy a las 00:00
$ayer        = new DateTime("yesterday");
$ultimoLunes = new DateTime("last monday");
var_dump($ayer < $hoy, $ultimoLunes < $hoy);                        // bool(true) bool(true)  (se comparan con < >)

// modify cambia el objeto; DateTimeImmutable devuelve un objeto nuevo y deja el original como estaba
$inicio = new DateTimeImmutable("2026-09-15");
$fin    = $inicio->modify("+9 months");
echo $inicio->format('d/m/Y'), " → ", $fin->format('d/m/Y'), "\n";   // 15/09/2026 → 15/06/2027

// add y sub reciben un DateInterval (P = periodo, T = parte de hora: P1Y2M10DT2H30M)
$entrega = $inicio->add(new DateInterval('P10D'));
echo $entrega->format('d/m/Y'), "\n";                               // 25/09/2026

// diff calcula la diferencia entre dos fechas: devuelve un DateInterval
$nacimiento = new DateTimeImmutable("2007-03-20");
$referencia = new DateTimeImmutable("2026-12-18");
$edad = $nacimiento->diff($referencia);
echo "Edad: {$edad->y} años, {$edad->m} meses y {$edad->d} días\n";   // Edad: 19 años, 8 meses y 28 días
echo "Días entre las dos fechas: ", $edad->days, "\n";               // Días entre las dos fechas: 7213
echo $edad->format('%y años y %m meses'), "\n";                       // 19 años y 8 meses

// DatePeriod recorre fechas de un intervalo: aquí, los lunes de octubre de 2026
$periodo = new DatePeriod(new DateTime("first monday of october 2026"), new DateInterval('P1W'),
                          new DateTime("2026-11-01"));
foreach ($periodo as $lunes) {
    echo $lunes->format('d/m '), "";                                // 05/10 12/10 19/10 26/10
}
echo "\n";

// Zonas horarias
$madrid = new DateTime("2026-12-18 10:00", new DateTimeZone("Europe/Madrid"));
$canarias = (clone $madrid)->setTimezone(new DateTimeZone("Atlantic/Canary"));
echo $madrid->format('H:i T'), " = ", $canarias->format('H:i T'), "\n";   // 10:00 CET = 09:00 WET
