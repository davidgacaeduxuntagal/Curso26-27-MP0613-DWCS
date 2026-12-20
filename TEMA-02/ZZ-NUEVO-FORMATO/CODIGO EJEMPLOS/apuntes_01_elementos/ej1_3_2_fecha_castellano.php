<?php
/*
 * ej1_3_2_fecha_castellano.php — Ejercicio resuelto: la fecha y la hora actuales en castellano
 * ENLACE: https://www.php.net/manual/es/class.intldateformatter.php
 *
 * ENUNCIADO EJEMPLO: cada vez que se abre o se actualiza la página aparece la fecha y la hora actuales en
 * castellano, por ejemplo: "Hoy es viernes, 18 de diciembre de 2026 y son las 10:15:30".
 *
 * date() y DateTime::format() escriben los nombres de días y meses en inglés. Se proponen dos soluciones:
 *  1) IntlDateFormatter (extensión intl, activada en XAMPP; en Linux: sudo apt install php8.3-intl), que sabe
 *     escribir la fecha en cualquier idioma;
 *  2) sin extensiones: dos arrays con los nombres en castellano y date('N') / date('n') como índices.
 */
date_default_timezone_set('Europe/Madrid');
$ahora = new DateTime();

// 1) Con IntlDateFormatter: el patrón usa los símbolos de ICU (EEEE = día de la semana, MMMM = mes...)
if (class_exists('IntlDateFormatter')) {
    $formateador = new IntlDateFormatter('es_ES', IntlDateFormatter::FULL, IntlDateFormatter::NONE,
        'Europe/Madrid', IntlDateFormatter::GREGORIAN, "'Hoy es' EEEE, d 'de' MMMM 'de' y 'y son las' HH:mm:ss");
    $fecha1 = $formateador->format($ahora);
} else {
    $fecha1 = 'La extensión intl no está activada';
}

// 2) Sin extensiones
$dias  = [1 => 'lunes', 'martes', 'miércoles', 'jueves', 'viernes', 'sábado', 'domingo'];
$meses = [1 => 'enero', 'febrero', 'marzo', 'abril', 'mayo', 'junio', 'julio', 'agosto', 'septiembre',
          'octubre', 'noviembre', 'diciembre'];
$fecha2 = 'Hoy es ' . $dias[(int) $ahora->format('N')] . ', ' . $ahora->format('j') . ' de '
        . $meses[(int) $ahora->format('n')] . ' de ' . $ahora->format('Y') . ' y son las ' . $ahora->format('H:i:s');
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Fecha en castellano</title>
</head>
<body style="background-color: antiquewhite">
<p><?= htmlspecialchars($fecha1) ?></p>
<p><?= htmlspecialchars($fecha2) ?></p>
</body>
</html>
