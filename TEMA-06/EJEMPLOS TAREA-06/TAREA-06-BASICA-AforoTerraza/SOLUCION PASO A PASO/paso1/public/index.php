<?php
/*
 * >>> PASO 1 de 4: descomposición del problema (solo TODOs y el esqueleto HTML, sin código PHP) <<<
 *
 * TAREA-06 BÁSICA: Aforo de la terraza del Bar Baio
 *  public/index.php: la única página. Muestra el estado de la terraza leído del fichero compartido (funciona
 *  aunque JavaScript no se ejecute) y, ANTES de escribir nada, atiende las llamadas de Jaxon a las funciones de
 *  src/ajax.php. Los botones (public/aforo.js) llaman a esas funciones y la página cambia sin recargarse.
 */

// TODO: cargar la configuración y las funciones del estado

// TODO: Jaxon: cargar la librería y las funciones AJAX, registrarlas y, si la petición es de Jaxon, responder (antes de cualquier salida)
// TODO: registrar también las funciones de las entradas y las salidas

// TODO: leer el estado de la terraza para dibujar la página (visita normal, sin AJAX)
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aforo de la terraza · Bar Baio</title>
    <link rel="stylesheet" href="estilos.css">
    <!-- TODO: los estilos de Jaxon (solo una regla para su paginación, que esta página no usa) -->
</head>

<body>
<main>
<h1>Terraza del Bar Baio</h1>

<!-- TODO: el panel: ocupación, plazas libres, porcentaje y hora; su clase (verde, ambar o rojo) es el semáforo -->
<section id="panel" class="panel">
    <p class="contador"><span id="ocupacion">0</span> / 40</p>
    <p><span id="libres">40</span> plazas libres · <span id="porcentaje">0</span> % ocupado</p>
    <p class="hora">Datos de las <span id="hora">--:--:--</span></p>
</section>

<form id="grupo" class="controles">
    <label>Camarero/a
        <select id="camarero" required>
            <option value="">— Elige —</option>
            <!-- TODO: una opción por camarero (constante CAMAREROS) -->
        </select>
    </label>
    <!-- TODO: el número de personas del grupo, con los límites de MAX_GRUPO (el servidor los vuelve a comprobar) -->
    <label>Personas del grupo
        <input type="number" id="personas" min="1" max="12" value="2" required>
    </label>
    <p class="botones">
        <button type="button" id="entrar" class="entra">Entra un grupo de <span class="n">2</span></button>
        <button type="button" id="salir" class="sale">Sale un grupo de <span class="n">2</span></button>
    </p>
</form>

<p class="acciones">
    <button type="button" id="actualizar">Actualizar</button>
    <button type="button" id="reiniciar" class="peligro">Reiniciar</button>
</p>
<noscript><p class="aviso">Sin JavaScript solo puedes ver el estado: recarga la página para ponerlo al día.</p></noscript>

<h2>Últimos movimientos</h2>
<!-- TODO: el historial, del movimiento más reciente al más antiguo (sin espacios dentro de <ol>: así, vacío, es :empty) -->
<ol id="historial"></ol>
<p class="vacio">Todavía no hay movimientos.</p>
</main>

<!-- TODO: el JavaScript de Jaxon (la librería, en dos ficheros de jsDelivr, y las funciones registradas), al final de la página -->
<script src="aforo.js"></script>
</body>

</html>
