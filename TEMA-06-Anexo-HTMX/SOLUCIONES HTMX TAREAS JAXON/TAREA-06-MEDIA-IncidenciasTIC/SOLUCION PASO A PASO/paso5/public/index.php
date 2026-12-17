<?php
/*
 * >>> PASO 5 de 6: cambio de estado solo para la coordinación TIC: Empezar con hx-vals y la fila sustituida (outerHTML), Resolver con la ventana <dialog> (hx-on), HX-Retarget para el error del comentario y HX-Trigger para cerrarla <<<
 *
 * TAREA-06 MEDIA: Tablón de incidencias TIC del IES de Rodeira (resuelta con htmx, sin Jaxon)
 *  public/index.php: el tablón. Exige la sesión y dibuja la página con el listado inicial. Desde ahí todo funciona
 *  sin recargar y SIN JavaScript propio: los atributos hx-* de los formularios y de los botones le dicen a htmx a
 *  qué endpoint llamar (filtrar.php, crear.php, resolver.php, estado.php, borrar.php) y dónde poner el HTML que
 *  devuelve. Con Jaxon, tablon.js llamaba a JaxonTablon.metodo(...) y el servidor contestaba con órdenes en JSON.
 */
// arranque: configuración, autoload propio, funciones y sesión
require __DIR__ . '/../arranque.php';

use Tic\Modelo\Estado;
use Tic\Modelo\Incidencias;
use Tic\Modelo\Sesion;

// sin sesión, al login; con sesión, los datos de la página
$usuario = Sesion::usuario();
if ($usuario === null) {
    header('Location: login.php');
    exit;
}
$contadores = Incidencias::contadores();
// el listado inicial (sin filtro) y las aulas de los desplegables
$incidencias = Incidencias::listar();
$aulas = Incidencias::aulas();
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Incidencias TIC · IES de Rodeira</title>
    <link rel="stylesheet" href="estilos.css">
    <!-- configuración de htmx: que intercambie también las respuestas 403, 404, 409 y 422 (los avisos y los errores de los formularios); por defecto, htmx 2 no intercambia ningún 4xx -->
    <meta name="htmx-config" content='{"responseHandling": [{"code": "204", "swap": false}, {"code": "[23]..", "swap": true}, {"code": "40[349]|422", "swap": true}, {"code": "[45]..", "swap": false, "error": true}]}'>
    <!-- htmx 2.0.11 (https://htmx.org, licencia 0BSD) -->
    <script src="js/htmx.min.js"></script>
</head>

<!-- hx-headers en <body>: se hereda, así que TODAS las peticiones de htmx de la página llevan la cabecera X-CSRF-Token con el token de la sesión -->
<body hx-headers='<?= hxJson(['X-CSRF-Token' => Sesion::token()]) ?>'>
<header>
    <h1>Incidencias TIC · IES de Rodeira</h1>
    <!-- quién ha entrado (nombre y rol) y el botón Salir (formulario POST "normal" a logout.php) -->
    <form method="post" action="logout.php" class="usuario">
        <span><?= e($usuario->nombre) ?> (<?= e($usuario->nombreRol()) ?>)</span>
        <button>Salir</button>
    </form>
</header>

<main>
    <!-- los contadores por estado: <p id="contadores"> con cada número en un <strong id="cont-abierta">... (htmlContadores) -->
    <?= htmlContadores($contadores) ?>
    <!-- #mensaje: lo sustituyen las respuestas (fuera de banda o con HX-Retarget) con "Incidencia n.º 8 registrada." o con un error -->
    <p id="mensaje" class="mensaje ok" role="status"></p>

    <section>
        <h2>Nueva incidencia</h2>
        <!-- el formulario de alta (fNueva) con hx-post a crear.php: lo escribe formularioNueva(), igual que la respuesta -->
        <?= formularioNueva($aulas) ?>
    </section>

    <section>
        <h2>Incidencias</h2>
        <!-- el filtro (fFiltro): al enviarlo, hx-get a filtrar.php con sus campos y la respuesta (las filas) dentro de #cuerpo; el texto filtra también mientras se escribe (hx-include añade el aula y el estado) -->
        <form id="fFiltro" class="filtro" hx-get="filtrar.php" hx-target="#cuerpo">
            <label>Aula
                <select name="aula">
                    <option value="">Todas</option>
                    <?php foreach ($aulas as $id => $nombre): ?>
                        <option value="<?= $id ?>"><?= e($nombre) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label>Estado
                <select name="estado">
                    <option value="">Todos</option>
                    <?php foreach (Estado::cases() as $estado): ?>
                        <option value="<?= e($estado->value) ?>"><?= e($estado->etiqueta()) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label>Texto
                <input type="search" name="texto" maxlength="50" placeholder="equipo o descripción"
                       hx-get="filtrar.php" hx-trigger="input changed delay:400ms" hx-include="#fFiltro">
            </label>
            <button>Filtrar</button>
        </form>
        <table>
            <thead>
            <tr><th>N.º</th><th>Fecha</th><th>Aula</th><th>Equipo</th><th>Descripción</th><th>Creada por</th><th>Estado</th><th></th></tr>
            </thead>
            <!-- el listado inicial: una fila por incidencia (filaIncidencia, la misma función que usan las respuestas) dentro de tbody#cuerpo -->
            <tbody id="cuerpo">
            <?php foreach ($incidencias as $incidencia): ?>
                <?= filaIncidencia($incidencia, $usuario) ?>
            <?php endforeach; ?>
            </tbody>
        </table>
        <!-- el aviso cuando no hay ninguna (lo cambian las respuestas de filtrar.php fuera de banda) -->
        <?= htmlSinResultados($incidencias === [] ? 'No hay incidencias.' : '') ?>
    </section>

    <!-- la ventana para resolver: resolver.php trae el formulario a #resolver y, al llegar (after-swap), hx-on la abre; el evento cerrar-resolver (cabecera HX-Trigger de estado.php) la cierra; Cancelar es un formulario method="dialog" (sin JavaScript) -->
    <dialog id="dResolver" hx-on::after-swap="if (!this.open) this.showModal()" hx-on:cerrar-resolver="this.close()">
        <div id="resolver"></div>
        <form method="dialog"><button class="secundario">Cancelar</button></form>
    </dialog>
</main>
</body>

</html>
