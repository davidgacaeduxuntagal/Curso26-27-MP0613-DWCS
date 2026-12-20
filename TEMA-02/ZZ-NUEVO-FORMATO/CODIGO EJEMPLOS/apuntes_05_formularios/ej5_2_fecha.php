<?php
/*
 * ej5_2_fecha.php — Ejercicio resuelto: mostrar en castellano una fecha introducida en un formulario
 * ENLACE: https://www.php.net/manual/es/function.checkdate.php
 *
 * ENUNCIADO EJEMPLO: a partir de un día, mes y año introducidos por el usuario (antes de mostrar la fecha se
 * comprueba que es correcta) se muestra en la misma página la fecha en castellano. Por ejemplo:
 * Día = 3, Mes = 6, Año = 2026  →  La fecha es miércoles, 3 de junio de 2026
 * (Por comodidad usaremos años a partir de 1900.)
 */
declare(strict_types=1);
date_default_timezone_set('Europe/Madrid');

$mensaje = '';
$correcta = false;
if (isset($_POST['enviar'])) {
    // filter_input devuelve el entero, false si no es un entero válido o null si el campo no llegó
    $dia  = filter_input(INPUT_POST, 'dia', FILTER_VALIDATE_INT);
    $mes  = filter_input(INPUT_POST, 'mes', FILTER_VALIDATE_INT);
    $anio = filter_input(INPUT_POST, 'anio', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1900, 'max_range' => 9999]]);
    if (is_int($dia) && is_int($mes) && is_int($anio) && checkdate($mes, $dia, $anio)) {
        $objFecha = DateTime::createFromFormat('!Y-n-j', "$anio-$mes-$dia");   // ! pone la hora a 00:00:00
        $formateador = new IntlDateFormatter('es_ES', IntlDateFormatter::FULL, IntlDateFormatter::NONE,
            'Europe/Madrid', IntlDateFormatter::GREGORIAN, "'La fecha es' EEEE, d 'de' MMMM 'de' y");
        $mensaje = $formateador->format($objFecha);
        $correcta = true;
    } else {
        $mensaje = '¡La fecha introducida es ERRÓNEA!';
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulario Fecha</title>
    <style>
        label { display: inline-block; width: 50px; font-weight: bold; }
        .ok { font-weight: bold; color: blue; }
        .error { font-weight: bold; color: #ff2525; }
    </style>
</head>
<body style="background: cadetblue">
<h3 style="text-align: center; font-weight: bold">Formulario Fecha</h3>
<?php if ($mensaje !== ''): ?>
    <p class="<?= $correcta ? 'ok' : 'error' ?>"><?= htmlspecialchars($mensaje) ?></p>
    <a href="<?= htmlspecialchars($_SERVER['PHP_SELF']) ?>"><button>Probar otra fecha</button></a>
<?php else: ?>
    <fieldset style="width: 40%; margin: auto">
        <form name="fecha" method="post" action="<?= htmlspecialchars($_SERVER['PHP_SELF']) ?>">
            <p><label for="dia">Día:</label>
                <input type="number" step="1" min="1" max="31" id="dia" name="dia" required></p>
            <p><label for="mes">Mes:</label>
                <input type="number" step="1" min="1" max="12" id="mes" name="mes" required></p>
            <p><label for="anio">Año:</label>
                <input type="number" step="1" min="1900" max="9999" id="anio" name="anio" required></p>
            <div style="text-align: center">
                <input type="submit" value="Enviar" name="enviar">
                <input type="reset" value="Limpiar">
            </div>
        </form>
    </fieldset>
<?php endif; ?>
</body>
</html>
