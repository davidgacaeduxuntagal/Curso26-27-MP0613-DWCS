<?php
/*
 * >>> PASO 1 de 4: descomposición del problema (solo TODOs, sin código PHP) <<<
 *
 * TAREA-05 BÁSICA: Preferencias de la carta del Bar Baio
 *  - index.php: muestra la carta aplicando las preferencias del cliente (idioma, tema de color, tamaño de letra
 *    y alérgenos), que se leen de las cookies con preferencia(). También cuenta las visitas de este navegador.
 *  - preferencias.php: el formulario que guarda (o borra) esas cookies.
 */

// TODO: contar la visita y cambiar la fecha de la última ANTES de escribir nada (setcookie envía una cabecera)

// TODO: preferencias con las que se muestra la carta

// TODO: agrupar los platos por categoría, en el orden de CATEGORIAS

// TODO: aviso si venimos de guardar las preferencias (index.php?guardado=1; cualquier otro valor se ignora)
// TODO: ... o de restablecerlas (index.php?restablecido=1)
?>
<!DOCTYPE html>
<!-- TODO: idioma de la página, título traducido y clases del tema y de la letra en <body> -->
<html lang="gl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bar Baio</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
<header class="cabecera">
    <h1>A carta do Bar Baio</h1>
    <nav><a href="preferencias.php">&#9881; Preferencias</a></nav>
</header>
<main>
    <!-- TODO: aviso de preferencias guardadas -->

    <!-- TODO: número de visitas y fecha de la anterior -->

    <!-- TODO: la carta por categorías: nombre en el idioma elegido, precio y alérgenos (si se quieren ver) -->
</main>
<footer>
    <!-- TODO: pie traducido -->
</footer>
</body>
</html>
