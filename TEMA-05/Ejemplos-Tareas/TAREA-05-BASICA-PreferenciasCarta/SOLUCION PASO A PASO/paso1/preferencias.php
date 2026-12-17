<?php
/*
 * >>> PASO 1 de 4: descomposición del problema (solo TODOs, sin código PHP) <<<
 *
 * TAREA-05 BÁSICA: Preferencias de la carta del Bar Baio
 *  - preferencias.php: formulario pegajoso con las preferencias. "Gardar" valida cada valor contra su lista
 *    blanca, lo guarda en una cookie y redirige a la carta (PRG); "Restablecer" borra todas las cookies.
 */

// TODO: botón "Restablecer": borrar todas las cookies de la carta y volver a ella con un mensaje (PRG)

// TODO: valores iniciales del formulario: las preferencias actuales (las de las cookies o las de por defecto)
// TODO: ¿ya se están recordando las preferencias en este navegador? (la casilla sale marcada)

// TODO: si se ha pulsado "Gardar": validar cada preferencia contra su lista blanca (formulario pegajoso)
    // TODO: casilla "Recordar en este navegador" (una casilla sin marcar no se envía)
    // TODO: sin errores: guardar cada preferencia en su cookie y volver a la carta (PRG)
        // TODO: guardar también si se recuerda o no (el navegador no nos dice cuándo caduca una cookie)
?>
<!DOCTYPE html>
<!-- TODO: idioma de la página, título traducido y clases del tema y de la letra en <body> -->
<html lang="gl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Preferencias da carta</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
<header class="cabecera">
    <h1>Preferencias da carta</h1>
    <nav><a href="index.php">&larr; Volver á carta</a></nav>
</header>
<main>
    <form method="post" class="preferencias">
        <!-- TODO: un grupo de botones de radio por preferencia, marcado con su valor (pegajoso), y su error -->

        <!-- TODO: casilla "Recordar en este navegador durante 30 días" (marcada si ya se recuerdan) -->

        <div class="botones">
            <!-- TODO: botón "Gardar" traducido (es el primero: el que pulsa Intro) -->
            <button name="guardar">Gardar</button>
            <!-- TODO: botón "Restablecer" (POST: borra datos, así que nunca un enlace GET) -->
        </div>
    </form>
</main>
</body>
</html>
