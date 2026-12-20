<?php
/*
 * >>> PASO 2 de 4: los concellos en config.php, la página con el desplegable y htmx: hx-get a prever.php al cargar y al cambiar, aviso «Consultando...» con hx-indicator, validación del id y aviso fuera de banda (hx-swap-oob); la previsión es todavía un texto provisional <<<
 *
 * TAREA-06 BÁSICA: El tiempo de las salidas de senderismo (resuelta con htmx, sin Jaxon)
 *  public/index.php: la página. Dibuja la lista de concellos, el aviso de "Consultando...", el párrafo de avisos
 *  y el hueco de la previsión. No hay JavaScript propio: los atributos hx-* del desplegable le dicen a htmx que,
 *  al abrir la página y cada vez que se elige un concello, pida prever.php?concello=ID y meta en #tempo el HTML
 *  que devuelve el servidor (con Jaxon, tempo.js llamaba a JaxonTempo.prever(id) y el servidor devolvía comandos).
 */
// cargar las constantes y las funciones (sin Composer: sin Jaxon no hay dependencias)
require __DIR__ . '/../src/config.php';
require __DIR__ . '/../src/funciones.php';
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sendeiros de Rodeira · El tiempo de las salidas</title>
    <link rel="stylesheet" href="estilos.css">
    <!-- htmx 2.0.11 (https://htmx.org, licencia 0BSD) -->
    <script src="js/htmx.min.js"></script>
</head>

<body>
<header>
    <h1>🥾 Sendeiros de Rodeira</h1>
    <p>Asociación de senderismo del IES de Rodeira (Cangas)</p>
</header>

<main>
    <!-- la próxima salida (de las constantes de config.php) -->
    <p class="salida">Próxima salida: <strong><?= e(CONCELLOS[PROXIMA_SALIDA]['ruta']) ?></strong>
        (<?= e(CONCELLOS[PROXIMA_SALIDA]['nombre']) ?>)</p>

    <h2>¿Qué tiempo va a hacer?</h2>
    <p>
        <label for="concello">Concello de la salida</label>
        <!-- htmx: al cargar la página (load) y al cambiar (change), GET a prever.php?concello=ID (el name y el value del select); la respuesta va dentro de #tempo y, mientras llega, se ve #consultando -->
        <select id="concello" name="concello"
                hx-get="prever.php"
                hx-trigger="change, load"
                hx-target="#tempo"
                hx-indicator="#consultando">
            <!-- una opción por concello; sale elegido el de la próxima salida -->
            <?php foreach (CONCELLOS as $id => $concello): ?>
                <option value="<?= e($id) ?>"<?= $id === PROXIMA_SALIDA ? ' selected' : '' ?>><?= e($concello['nombre']) ?> · <?= e($concello['ruta']) ?></option>
            <?php endforeach; ?>
        </select>
    </p>

    <!-- el aviso de "Consultando...": oculto; htmx le pone la clase htmx-request mientras espera la respuesta (hx-indicator) y el CSS lo enseña -->
    <p id="consultando" class="aviso info consultando" role="status">Consultando el tiempo del concello elegido...</p>
    <!-- #tempo lo rellena la respuesta de prever.php; #aviso lo sustituye el párrafo "fuera de banda" (hx-swap-oob) que viene en la misma respuesta -->
    <p id="aviso" class="aviso" role="status"></p>
    <div id="tempo"></div>
</main>

<footer>
    Datos meteorológicos: <a href="https://open-meteo.com/">Open-Meteo.com</a> (licencia CC BY 4.0).
</footer>
</body>

</html>
