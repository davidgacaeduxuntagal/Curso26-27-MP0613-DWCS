<?php
/*
 * >>> PASO 1 de 4: descomposición del problema (solo TODOs, sin código PHP) <<<
 *
 * TAREA-06 BÁSICA: El tiempo de las salidas de senderismo
 *  public/index.php: la única página. Registra la clase Tempo en Jaxon y, si la petición es una llamada de Jaxon,
 *  la atiende y termina (antes de escribir nada). Si no, dibuja la página: la lista de concellos, el párrafo de
 *  avisos y el hueco de la previsión. El JavaScript (tempo.js) llama a JaxonTempo.prever(id) cada vez que se
 *  elige un concello; la respuesta de Jaxon rellena #tempo y #aviso.
 */
// TODO: cargar Composer (Jaxon y las clases de src/), las constantes y las funciones

// TODO: Jaxon: registrar la clase Tempo y, si la petición es de Jaxon, responder y terminar (antes de cualquier salida)
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sendeiros de Rodeira · El tiempo de las salidas</title>
    <link rel="stylesheet" href="estilos.css">
</head>

<body>
<header>
    <h1>🥾 Sendeiros de Rodeira</h1>
    <p>Asociación de senderismo del IES de Rodeira (Cangas)</p>
</header>

<main>
    <!-- TODO: la próxima salida (de las constantes de config.php) -->

    <h2>¿Qué tiempo va a hacer?</h2>
    <p>
        <label for="concello">Concello de la salida</label>
        <select id="concello">
            <!-- TODO: una opción por concello; sale elegido el de la próxima salida -->
        </select>
    </p>

    <!-- los rellena la respuesta de Jaxon -->
    <p id="aviso" class="aviso" role="status"></p>
    <div id="tempo"></div>
</main>

<footer>
    Datos meteorológicos: <a href="https://open-meteo.com/">Open-Meteo.com</a> (licencia CC BY 4.0).
</footer>

<!-- TODO: el JavaScript de Jaxon (la librería jaxon-js y el objeto JaxonTempo) y, después, el nuestro, que lo usa -->
<script src="tempo.js"></script>
</body>

</html>
