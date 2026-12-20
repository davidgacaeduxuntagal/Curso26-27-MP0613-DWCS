<?php
/*
 * >>> PASO 1 de 6: descomposición del problema (solo TODOs y el esqueleto HTML, sin código PHP) <<<
 *
 * TAREA-06 MEDIA: Tablón de incidencias TIC del IES de Rodeira
 *  public/index.php: el tablón. Primero registra la clase Tablon de Jaxon y, si la petición es una llamada AJAX,
 *  la atiende y termina (antes de escribir nada). Si es una visita normal, exige la sesión y dibuja la página con
 *  el listado inicial; desde ahí todo funciona sin recargar (tablon.js llama a los métodos de JaxonTablon).
 */
// TODO: arranque: configuración, autoload de Composer y sesión

// TODO: Jaxon: registrar la clase Tablon y, si es una llamada de Jaxon, responder y terminar (antes de cualquier salida)

// TODO: visita normal: sin sesión, al login; con sesión, los datos de la página
// TODO: el listado inicial (sin filtro) y las aulas de los desplegables
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Incidencias TIC · IES de Rodeira</title>
    <link rel="stylesheet" href="estilos.css">
</head>

<body>
<header>
    <h1>Incidencias TIC · IES de Rodeira</h1>
    <!-- TODO: quién ha entrado (nombre y rol) y el botón Salir (formulario POST a logout.php) -->
</header>

<main>
    <!-- TODO: los contadores por estado: cada número en un elemento con id (cont-abierta...) para cambiarlo con Jaxon -->
    <p id="mensaje" class="ok" role="status"></p>

    <section>
        <h2>Nueva incidencia</h2>
        <!-- TODO: el formulario de alta (fNueva): aula, equipo y descripción, con un span de error junto a cada campo -->
    </section>

    <section>
        <h2>Incidencias</h2>
        <!-- TODO: el formulario del filtro (fFiltro): aula, estado y texto -->
        <table>
            <thead>
            <tr><th>N.º</th><th>Fecha</th><th>Aula</th><th>Equipo</th><th>Descripción</th><th>Creada por</th><th>Estado</th><th></th></tr>
            </thead>
            <!-- TODO: el listado inicial: una fila por incidencia (filaIncidencia) dentro de tbody#cuerpo -->
        </table>
        <!-- TODO: el aviso cuando no hay ninguna -->
    </section>

    <!-- TODO: la ventana para resolver una incidencia: el comentario de resolución (fResolver) -->
</main>

<!-- TODO: el JavaScript de Jaxon (getJs y getScript: crea JaxonTablon) y después el de la página -->
</body>

</html>
