<?php
/*
 * >>> PASO 5 de 6: cambio de estado solo para la coordinación TIC: botones Empezar / Resolver, ventana con el comentario y UPDATE con el estado anterior en el WHERE <<<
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

// Jaxon: registrar la clase Tablon y, si es una llamada de Jaxon, responder y terminar (antes de cualquier salida)
use Jaxon\Exception\RequestException;
use Jaxon\Jaxon;
use function Jaxon\jaxon;

$jaxon = jaxon();
$jaxon->setOption('core.language', 'es');                     // los mensajes de error de Jaxon (al registro), en castellano
$jaxon->register(Jaxon::CALLABLE_CLASS, Tablon::class);       // en JavaScript: JaxonTablon.metodo(...)
try {
    if ($jaxon->canProcessRequest()) {
        $jaxon->processRequest();                             // responde con JSON y termina el script
    }
} catch (Throwable $e) {
    // Petición fabricada a mano: una clase o un método que no existen o que no se pueden llamar (privados, los
    // heredados de FuncComponent...) dan RequestException, y unos "args" que no son una lista, TypeError.
    // Cualquier otra cosa es un fallo nuestro: 500 (una excepción dentro de un método de Tablon, por ejemplo con la
    // base de datos parada, Jaxon 5 la entrega envuelta en una AppException). El detalle, siempre al registro.
    error_log((string) $e);
    $peticionMala = $e instanceof RequestException || $e instanceof TypeError;
    http_response_code($peticionMala ? 400 : 500);
    exit($peticionMala ? 'Petición no válida.' : 'No se ha podido completar la operación.');
}

// visita normal: sin sesión, al login; con sesión, los datos de la página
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
        <!-- el formulario de alta (fNueva): aula, equipo y descripción, con un span de error junto a cada campo -->
        <form id="fNueva" class="formulario">
            <label>Aula
                <select name="aula" id="nueva-aula" required>
                    <option value="">-- elige el aula --</option>
                    <?php foreach ($aulas as $id => $nombre): ?>
                        <option value="<?= $id ?>"><?= e($nombre) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <span class="error" id="error-aula"></span>
            <label>Equipo
                <input name="equipo" id="nueva-equipo" maxlength="40" required placeholder="PC-07, proyector, impresora...">
            </label>
            <span class="error" id="error-equipo"></span>
            <label>Descripción
                <textarea name="descripcion" id="nueva-descripcion" maxlength="500" rows="3" required
                          placeholder="Qué pasa, desde cuándo..."></textarea>
            </label>
            <span class="error" id="error-descripcion"></span>
            <p><button>Registrar la incidencia</button></p>
        </form>
    </section>

    <section>
        <h2>Incidencias</h2>
        <!-- el formulario del filtro (fFiltro): aula, estado y texto -->
        <form id="fFiltro" class="filtro">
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
            <label>Texto <input type="search" name="texto" maxlength="50" placeholder="equipo o descripción"></label>
            <button>Filtrar</button>
        </form>
        <table>
            <thead>
            <tr><th>N.º</th><th>Fecha</th><th>Aula</th><th>Equipo</th><th>Descripción</th><th>Creada por</th><th>Estado</th><th></th></tr>
            </thead>
            <!-- el listado inicial: una fila por incidencia (filaIncidencia) dentro de tbody#cuerpo -->
            <tbody id="cuerpo">
            <?php foreach ($incidencias as $incidencia): ?>
                <?= filaIncidencia($incidencia, $usuario) ?>
            <?php endforeach; ?>
            </tbody>
        </table>
        <!-- el aviso cuando no hay ninguna -->
        <p id="sinResultados"><?= $incidencias === [] ? 'No hay incidencias.' : '' ?></p>
    </section>

    <!-- la ventana para resolver una incidencia: el comentario de resolución (fResolver) -->
    <dialog id="dResolver">
        <form id="fResolver" class="formulario">
            <h2>Resolver la incidencia n.º <span id="resolver-numero"></span></h2>
            <input type="hidden" name="incidencia" id="resolver-id">
            <label>Cómo se ha resuelto
                <textarea name="comentario" id="resolver-comentario" maxlength="300" rows="3" required></textarea>
            </label>
            <span class="error" id="error-comentario"></span>
            <p><button>Marcar como resuelta</button> <button type="button" id="cancelarResolver" class="secundario">Cancelar</button></p>
        </form>
    </dialog>
</main>

<!-- el JavaScript de Jaxon (getJs y getScript: crea JaxonTablon) y después el de la página -->
<?php
echo $jaxon->getJs();
echo $jaxon->getScript();
?>
<script src="tablon.js"></script>
</body>

</html>
