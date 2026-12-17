<?php
/*
 * >>> PASO 3 de 4: la primera API web: pedir la previsión a Open-Meteo desde PHP (URL, file_get_contents, json_decode), dibujar la tabla y avisar si el servicio no responde <<<
 *
 * TAREA-06 BÁSICA: El tiempo de las salidas de senderismo
 *  public/index.php: la única página. Registra la clase Tempo en Jaxon y, si la petición es una llamada de Jaxon,
 *  la atiende y termina (antes de escribir nada). Si no, dibuja la página: la lista de concellos, el párrafo de
 *  avisos y el hueco de la previsión. El JavaScript (tempo.js) llama a JaxonTempo.prever(id) cada vez que se
 *  elige un concello; la respuesta de Jaxon rellena #tempo y #aviso.
 */
// cargar Composer (Jaxon y las clases de src/), las constantes y las funciones
require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../src/config.php';
require __DIR__ . '/../src/funciones.php';

use Jaxon\Jaxon;
use function Jaxon\jaxon;

// Jaxon: registrar la clase Tempo y, si la petición es de Jaxon, responder y terminar (antes de cualquier salida)
$jaxon = jaxon();
$jaxon->register(Jaxon::CALLABLE_CLASS, Tempo::class);      // en JavaScript: JaxonTempo.prever(...)
try {
    if ($jaxon->canProcessRequest()) {
        $jaxon->processRequest();                            // envía la respuesta (JSON) y termina el script
    }
} catch (Throwable $ex) {
    // Una petición fabricada a mano (una clase o un método que no existen o no se pueden llamar, unos argumentos
    // que no son una lista...): Jaxon lanza una excepción. Al registro del servidor, y al navegador un 400 sin
    // detalles técnicos.
    error_log($ex->getMessage());
    http_response_code(400);
    exit('Petición no válida.');
}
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
    <!-- la próxima salida (de las constantes de config.php) -->
    <p class="salida">Próxima salida: <strong><?= e(CONCELLOS[PROXIMA_SALIDA]['ruta']) ?></strong>
        (<?= e(CONCELLOS[PROXIMA_SALIDA]['nombre']) ?>)</p>

    <h2>¿Qué tiempo va a hacer?</h2>
    <p>
        <label for="concello">Concello de la salida</label>
        <select id="concello">
            <!-- una opción por concello; sale elegido el de la próxima salida -->
            <?php foreach (CONCELLOS as $id => $concello): ?>
                <option value="<?= e($id) ?>"<?= $id === PROXIMA_SALIDA ? ' selected' : '' ?>><?= e($concello['nombre']) ?> · <?= e($concello['ruta']) ?></option>
            <?php endforeach; ?>
        </select>
    </p>

    <!-- los rellena la respuesta de Jaxon -->
    <p id="aviso" class="aviso" role="status"></p>
    <div id="tempo"></div>
</main>

<footer>
    Datos meteorológicos: <a href="https://open-meteo.com/">Open-Meteo.com</a> (licencia CC BY 4.0).
</footer>

<!-- el JavaScript de Jaxon (la librería jaxon-js y el objeto JaxonTempo) y, después, el nuestro, que lo usa -->
<?php
echo $jaxon->getJs();                                        // la librería jaxon-js (chibi.js y jaxon.core.js, de jsDelivr)
echo $jaxon->getScript();                                    // la configuración y JaxonTempo.prever()
?>
<script src="tempo.js"></script>
</body>

</html>
