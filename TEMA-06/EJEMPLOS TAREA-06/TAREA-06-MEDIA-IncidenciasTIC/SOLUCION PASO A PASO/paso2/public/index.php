<?php
/*
 * >>> PASO 2 de 6: capas y acceso: Composer, config y arranque, Conexion, Usuario, Estado y Sesion; login con password_verify, logout por POST y la página protegida con los contadores <<<
 *
 * TAREA-06 MEDIA: Tablón de incidencias TIC del IES de Rodeira
 *  public/index.php: el tablón. Primero registra la clase Tablon de Jaxon y, si la petición es una llamada AJAX,
 *  la atiende y termina (antes de escribir nada). Si es una visita normal, exige la sesión y dibuja la página con
 *  el listado inicial; desde ahí todo funciona sin recargar (tablon.js llama a los métodos de JaxonTablon).
 */
// arranque: configuración, autoload de Composer y sesión
require __DIR__ . '/../arranque.php';

use Tic\Modelo\Estado;
use Tic\Modelo\Incidencias;
use Tic\Modelo\Sesion;

// TODO: Jaxon: registrar la clase Tablon y, si es una llamada de Jaxon, responder y terminar (antes de cualquier salida)

// visita normal: sin sesión, al login; con sesión, los datos de la página
$usuario = Sesion::usuario();
if ($usuario === null) {
    header('Location: login.php');
    exit;
}
$contadores = Incidencias::contadores();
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
    <!-- quién ha entrado (nombre y rol) y el botón Salir (formulario POST a logout.php) -->
    <form method="post" action="logout.php" class="usuario">
        <span><?= e($usuario->nombre) ?> (<?= e($usuario->nombreRol()) ?>)</span>
        <button>Salir</button>
    </form>
</header>

<main>
    <!-- los contadores por estado: cada número en un elemento con id (cont-abierta...) para cambiarlo con Jaxon -->
    <p class="contadores">
        <?php foreach (Estado::cases() as $estado): ?>
            <span class="estado-<?= e($estado->value) ?>"><?= e($estado->etiqueta()) ?>: <strong id="cont-<?= e($estado->value) ?>"><?= $contadores[$estado->value] ?></strong></span>
        <?php endforeach; ?>
    </p>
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
            <tbody id="cuerpo"></tbody>
        </table>
        <!-- TODO: el aviso cuando no hay ninguna -->
    </section>

    <!-- TODO: la ventana para resolver una incidencia: el comentario de resolución (fResolver) -->
</main>

<!-- TODO: el JavaScript de Jaxon (getJs y getScript: crea JaxonTablon) y después el de la página -->
</body>

</html>
