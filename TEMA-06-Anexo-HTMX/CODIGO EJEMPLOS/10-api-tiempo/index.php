<?php
/*
 * 10-api-tiempo/index.php
 * htmx + una API web: al elegir una ciudad, htmx pide tiempo-ciudad.php?ciudad=...; ese PHP pide el tiempo a
 * Open-Meteo DESDE EL SERVIDOR y devuelve el HTML, que htmx coloca en <div id="tiempo">. El navegador solo
 * habla con nuestro servidor.
 *
 *  - El <select> lleva name="ciudad": htmx envía el valor del propio elemento que hace la petición
 *    (?ciudad=vigo) sin necesidad de hx-include.
 *  - hx-trigger="change, load": al cambiar de ciudad y también nada más cargar la página (la primera ciudad).
 *  - hx-indicator="#cargando": mientras dura la petición, #cargando recibe la clase htmx-request y se ve.
 *  - hx-sync="this:replace": si cambias de ciudad antes de que llegue la respuesta anterior, htmx cancela la
 *    petición anterior y hace la nueva (sin esto, podría llegar tarde la de la ciudad anterior y quedarse).
 *  - Sin JavaScript: el formulario GET envía index.php?ciudad=..., que pinta el tiempo en el servidor con la
 *    misma función vistaTiempo().
 *
 * Con Jaxon (11-jaxon-api-tiempo/public/index.php): botón con onclick → jaxon_verTiempo(ciudad) → la función
 * PHP respondía $respuesta->assign('tiempo', 'innerHTML', $html). Con htmx no hay JavaScript propio y el PHP
 * devuelve el HTML directamente.
 *
 * Cómo probarlo: en la carpeta CODIGO EJEMPLOS, php -S localhost:8000
 * y abre http://localhost:8000/10-api-tiempo/
 * Sin red (o para no depender de ella en clase), arranca el servidor con la variable MODO_SIN_RED=1:
 *     MODO_SIN_RED=1 php -S localhost:8000          (PowerShell: $env:MODO_SIN_RED="1"; php -S localhost:8000)
 * F12 → Red: GET tiempo-ciudad.php?ciudad=... con HX-Request: true; la respuesta es HTML, no JSON. La petición
 * a api.open-meteo.com NO aparece: la hace PHP.
 */
declare(strict_types=1);

require __DIR__ . '/tiempo.php';
require __DIR__ . '/vistas.php';

$ciudad = ciudadPedida();          // solo si se ha enviado el formulario sin JavaScript
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>El tiempo con htmx y Open-Meteo</title>
    <link rel="stylesheet" href="estilos.css">
    <!-- htmx 2.0.11 (https://htmx.org, licencia 0BSD) -->
    <script src="js/htmx.min.js"></script>
</head>
<body>
<h1>El tiempo en Galicia (htmx + Open-Meteo)</h1>
<form class="caja" action="index.php" method="get">
    <label>Ciudad:
        <select name="ciudad"
                hx-get="tiempo-ciudad.php"
                hx-trigger="change, load"
                hx-target="#tiempo"
                hx-indicator="#cargando"
                hx-sync="this:replace">
            <?php foreach (CIUDADES as $clave => [$nombre]): ?>
                <option value="<?= e($clave) ?>"<?= $clave === $ciudad ? ' selected' : '' ?>><?= e($nombre) ?></option>
            <?php endforeach; ?>
        </select>
    </label>
    <noscript><button>Ver el tiempo</button></noscript>
    <span id="cargando" class="htmx-indicator">Consultando Open-Meteo…</span>
</form>
<div id="tiempo" class="caja">
    <?= $ciudad !== null ? vistaTiempo($ciudad) : '<p class="nota">Elige una ciudad.</p>' ?>
</div>
<p><small>Datos: <a href="https://open-meteo.com/">Open-Meteo.com</a> (CC BY 4.0)</small></p>
</body>
</html>
