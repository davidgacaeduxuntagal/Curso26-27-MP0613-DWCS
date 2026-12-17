<?php
/*
 * >>> PASO 3 de 4: htmx: «Actualizar» con hx-get (panel + historial por OOB, sondeo cada 30 s) y «Reiniciar» con hx-post, hx-confirm y HX-Trigger; sin JavaScript, GET y PRG <<<
 *
 * TAREA-06 BÁSICA: Aforo de la terraza del Bar Baio (con htmx, sin Jaxon)
 *  public/index.php: la única página. Muestra el estado de la terraza leído del fichero compartido y atiende los
 *  botones, que son formularios normales (POST o GET a esta misma página). Sin JavaScript, la página se recarga
 *  (PRG); con htmx (los atributos hx-*), el mismo PHP contesta solo con el trozo de HTML que cambia.
 */
declare(strict_types=1);

// cargar la configuración, las funciones del estado y las vistas
require __DIR__ . '/../src/config.php';
require __DIR__ . '/../src/estado.php';
require __DIR__ . '/../src/vistas.php';
// cargar las acciones de los botones
require __DIR__ . '/../src/acciones.php';

// los datos de la página: el estado (si un botón no lo ha leído ya, se lee al final) y lo elegido en el formulario
$estado = null;
// TODO: el camarero que se recuerda después de un POST sin JavaScript (PRG a index.php?camarero=Uxía), validado
$camareroElegido = '';
$personasElegidas = 2;
// TODO: el aviso que se enseña en la página (sin JavaScript) si un grupo no puede entrar o salir

// esta URL devuelve dos cosas (la página entera o un fragmento) según la cabecera HX-Request: que las cachés lo sepan
header('Vary: HX-Request');
$metodo = $_SERVER['REQUEST_METHOD'] ?? 'GET';

// un botón (POST): ¿cuál? Lo dice el name="accion" y el value del botón pulsado (htmx también lo manda)
if ($metodo === 'POST') {
    $accion = $_POST['accion'] ?? null;

    // cualquier otra acción (o ninguna, o un array): la petición está manipulada
    if (!in_array($accion, ['reiniciar', 'entra', 'sale'], true)) {
        http_response_code(400);
        exit('Petición no válida.');
    }

    // «Reiniciar»: con htmx no devuelve el panel: lanza el evento terrazaCambiada (cabecera HX-Trigger) y el formulario «Actualizar», que lo escucha, repinta la terraza; sin JavaScript, PRG
    if ($accion === 'reiniciar') {
        reiniciar();
        if (esPeticionHtmx()) {
            header('HX-Trigger: terrazaCambiada');
            // TODO: y quita el aviso que hubiera (por OOB: el formulario tiene hx-swap="none")
            exit;
        }
        header('Location: index.php', true, 303);   // PRG: recargar la página no repite el POST
        exit;
    }

    // TODO: «Entra un grupo» / «Sale un grupo»: validar, cambiar el fichero con el bloqueo y contestar
}

// «Actualizar» con htmx (el botón, el sondeo cada 30 s o el evento terrazaCambiada: un GET con HX-Request): el panel y, por OOB, la lista entera
if ($metodo === 'GET' && esPeticionHtmx()) {
    $estado = leerEstado();
    echo htmlPanel($estado), "\n", htmlHistorial($estado['movimientos'], true);
    exit;
}

// leer el estado de la terraza para dibujar la página (visita normal, sin htmx)
$estado ??= leerEstado();
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aforo de la terraza · Bar Baio</title>
    <link rel="stylesheet" href="estilos.css">
    <!-- TODO: en la página solo se ven los MAX_MOVIMIENTOS primeros movimientos (lo que hacía recortarHistorial() con Jaxon, sin JavaScript) -->
    <!-- htmx 2.0.11 (https://htmx.org, licencia 0BSD): nuestra copia, sin CDN -->
    <script src="js/htmx.min.js"></script>
</head>

<body>
<main>
<h1>Terraza del Bar Baio</h1>

<!-- el panel: ocupación, plazas libres, porcentaje y hora; su clase (verde, ambar o rojo) es el semáforo (lo pinta htmlPanel(), igual que en las respuestas a htmx) -->
<?= htmlPanel($estado) ?>

<!-- TODO: el aviso (lo que con Jaxon era un alert): vacío no se ve; htmx lo cambia por OOB o con HX-Retarget -->

<!-- TODO: el formulario del grupo: sin JavaScript, un POST normal; con htmx, hx-post y la respuesta sustituye al panel entero (outerHTML) -->
<form id="grupo" class="controles" method="post" action="index.php">
    <label>Camarero/a
        <select id="camarero" name="camarero" required>
            <option value="">— Elige —</option>
            <!-- una opción por camarero (constante CAMAREROS); la elegida, con selected -->
            <?php foreach (CAMAREROS as $nombre): ?>
                <option<?= $nombre === $camareroElegido ? ' selected' : '' ?>><?= e($nombre) ?></option>
            <?php endforeach; ?>
        </select>
    </label>
    <!-- el número de personas del grupo, con los límites de MAX_GRUPO (el servidor los vuelve a comprobar) -->
    <label>Personas del grupo
        <input type="number" id="personas" name="personas" min="1" max="<?= MAX_GRUPO ?>"
               value="<?= $personasElegidas ?>" required>
    </label>
    <!-- los dos botones (name="accion": el servidor sabe cuál se ha pulsado) con el número de personas -->
    <p class="botones">
        <button id="entrar" name="accion" value="entra" class="entra">Entra un grupo de <span class="n"><?= $personasElegidas ?></span></button>
        <button id="salir" name="accion" value="sale" class="sale">Sale un grupo de <span class="n"><?= $personasElegidas ?></span></button>
    </p>
</form>

<div class="acciones">
    <!-- «Actualizar»: sin JavaScript, un GET normal; con htmx, hx-get al pulsar, cada 30 segundos (sondeo) y cuando llega el evento terrazaCambiada -->
    <form id="form-actualizar" method="get" action="index.php"
          hx-get="index.php" hx-target="#panel" hx-swap="outerHTML"
          hx-trigger="submit, every 30s, terrazaCambiada from:body">
        <button id="actualizar">Actualizar</button>
    </form>
    <!-- «Reiniciar»: hx-confirm pide confirmación antes de hacer la petición; hx-swap="none": la respuesta no sustituye nada -->
    <form id="form-reiniciar" method="post" action="index.php"
          hx-post="index.php" hx-swap="none"
          hx-confirm="¿Vaciar la terraza y borrar los movimientos? (al empezar el turno)">
        <button id="reiniciar" name="accion" value="reiniciar" class="peligro">Reiniciar</button>
    </form>
</div>
<!-- TODO: sin JavaScript todo funciona (los botones son formularios normales), solo que cada uno recarga la página -->
<noscript><p class="nota">Sin JavaScript solo puedes ver el estado: recarga la página para ponerlo al día.</p></noscript>

<h2>Últimos movimientos</h2>
<!-- el historial, del movimiento más reciente al más antiguo (htmlHistorial(): sin espacios dentro de <ol>, así vacía es :empty) -->
<?= htmlHistorial($estado['movimientos']) ?>
<p class="vacio">Todavía no hay movimientos.</p>
</main>
</body>

</html>
