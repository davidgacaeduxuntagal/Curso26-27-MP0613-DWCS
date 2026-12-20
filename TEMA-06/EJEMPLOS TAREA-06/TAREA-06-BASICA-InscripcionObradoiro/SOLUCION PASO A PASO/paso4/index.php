<?php
/*
 * >>> PASO 4 de 4 (ÚLTIMO): SOLUCIÓN COMPLETA <<<
 *
 * TAREA-06 BÁSICA: Inscripción en el obradoiro de robótica
 *  - index.php: formulario de inscripción (POST a sí mismo) y lista de inscritos de un turno (GET ?turno=lunes).
 *  - La validación buena es la del servidor: validarInscripcion() y, antes de guardar, plazas y correo repetido.
 *    La del navegador (atributos HTML5 e inscripcion.js) solo ayuda a rellenar: se puede saltar.
 *  - Las inscripciones se guardan en datos/inscripciones.json; comprobar.php las consulta para el AJAX.
 */
// tipos estrictos y ficheros comunes: las reglas (config.php) y las funciones auxiliares (funciones.php)
declare(strict_types=1);
require __DIR__ . '/config.php';
require __DIR__ . '/funciones.php';

// sesión, solo para el mensaje flash que se enseña después de la redirección (y se borra)
session_start(['cookie_httponly' => true, 'cookie_samesite' => 'Lax']);
$flash = $_SESSION['flash'] ?? '';
unset($_SESSION['flash']);

// leer las inscripciones del fichero (si está roto: un mensaje sin detalles técnicos y terminar)
try {
    $inscripciones = leerInscripciones();
} catch (JsonException $e) {
    error_log('Obradoiro: ' . $e->getMessage());
    http_response_code(500);
    exit('Ahora mismo no se pueden consultar las inscripciones. Inténtalo más tarde.');
}

// valores del formulario (vacíos la primera vez) y errores de cada campo
$datos = ['nombre' => '', 'correo' => '', 'curso' => '', 'turno' => ''];
$errores = [];

// si llega el formulario (POST): validar en el servidor todo lo que llega, aunque el navegador ya lo haya comprobado
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    [$datos, $errores] = validarInscripcion($_POST);
    // si es correcto: comprobar OTRA VEZ plazas y correo repetido (lo que dijo el AJAX ya puede haber cambiado), guardar y redirigir (PRG)
    if (!$errores) {
        $errores = erroresDisponibilidad($datos, $inscripciones);
    }
    if (!$errores) {
        $inscripciones[] = $datos + ['fecha' => date('Y-m-d H:i:s')];
        if (guardarInscripciones($inscripciones)) {
            $_SESSION['flash'] = "Inscripción hecha: {$datos['nombre']}, en el turno «"
                . TURNOS[$datos['turno']]['nombre'] . '».';
            header('Location: index.php?turno=' . urlencode($datos['turno']));
            exit;
        }
        $errores['general'] = 'No se ha podido guardar la inscripción. Inténtalo otra vez.';
    }
}

// turno cuya lista de inscritos se quiere ver (?turno=lunes); si no es uno de los turnos, ninguno
$turnoLista = texto($_GET['turno'] ?? null);
if (!isset(TURNOS[$turnoLista])) {
    $turnoLista = '';
}

// reglas para JavaScript: las mismas constantes, en JSON seguro dentro de <script> (JSON_HEX_*: sin < > & ' ")
$reglasJs = json_encode([
    'nombreMin' => NOMBRE_MIN,
    'nombreMax' => NOMBRE_MAX,
    'cursos' => CURSOS,
    'turnos' => TURNOS,
], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_THROW_ON_ERROR);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Obradoiro de robótica - Inscripción</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
<header>
    <h1>Obradoiro de robótica</h1>
    <p>Departamento de Tecnología · IES de Rodeira · Semana de la Ciencia</p>
</header>
<main>
    <!-- mensaje de la petición anterior (flash): se ve una sola vez -->
    <?php if ($flash !== ''): ?>
        <p class="flash"><?= e($flash) ?></p>
    <?php endif; ?>

    <section>
        <h2>Inscripción</h2>
        <p>Rellena tus datos y elige un turno. Cada persona se puede inscribir en <strong>un solo turno</strong>.</p>
        <!-- error general (no se ha podido guardar) -->
        <?php if (isset($errores['general'])): ?>
            <p class="error"><?= e($errores['general']) ?></p>
        <?php endif; ?>
        <!-- formulario con la URL de comprobar.php en un atributo data-* (JavaScript la lee con dataset) -->
        <form method="post" action="index.php" id="inscripcion" data-comprobar="comprobar.php">
            <div class="campo">
                <label for="nombre">Nombre y apellidos</label>
                <!-- campo pegajoso (con lo que se escribió) y límites de config.php como atributos HTML5; debajo, su error -->
                <input type="text" id="nombre" name="nombre" value="<?= e($datos['nombre']) ?>" required
                       minlength="<?= NOMBRE_MIN ?>" maxlength="<?= NOMBRE_MAX ?>" autocomplete="name">
                <?php if (isset($errores['nombre'])): ?>
                    <p class="error"><?= e($errores['nombre']) ?></p>
                <?php endif; ?>
            </div>
            <div class="campo">
                <label for="correo">Correo electrónico</label>
                <!-- campo pegajoso de tipo email con maxlength y pattern de config.php; debajo, su error -->
                <input type="email" id="correo" name="correo" value="<?= e($datos['correo']) ?>" required
                       maxlength="<?= CORREO_MAX ?>" pattern="<?= e(CORREO_PATRON) ?>" autocomplete="email">
                <?php if (isset($errores['correo'])): ?>
                    <p class="error"><?= e($errores['correo']) ?></p>
                <?php endif; ?>
                <!-- párrafo donde JavaScript dice si el correo ya está inscrito (aria-live: lo leen los lectores de pantalla) -->
                <p id="info-correo" class="info" aria-live="polite"></p>
            </div>
            <div class="campo">
                <label for="curso">Curso</label>
                <select id="curso" name="curso" required>
                    <option value="">Elige tu curso</option>
                    <!-- una opción por cada curso de CURSOS (seleccionada la que se eligió) -->
                    <?php foreach (CURSOS as $clave => $nombreCurso): ?>
                        <option value="<?= e($clave) ?>"<?= $datos['curso'] === $clave ? ' selected' : '' ?>><?= e($nombreCurso) ?></option>
                    <?php endforeach; ?>
                </select>
                <!-- error del curso -->
                <?php if (isset($errores['curso'])): ?>
                    <p class="error"><?= e($errores['curso']) ?></p>
                <?php endif; ?>
            </div>
            <div class="campo">
                <label for="turno">Turno</label>
                <select id="turno" name="turno" required>
                    <option value="">Elige un turno</option>
                    <!-- una opción por cada turno de TURNOS (seleccionada la que se eligió) -->
                    <?php foreach (TURNOS as $clave => $turno): ?>
                        <!-- con las plazas que quedan (así se ven también sin JavaScript) -->
                        <?php $libres = plazasLibres($inscripciones, $clave); ?>
                        <option value="<?= e($clave) ?>"<?= $datos['turno'] === $clave ? ' selected' : '' ?>><?= e($turno['nombre']) ?>
                            — <?= match ($libres) { 0 => 'completo', 1 => 'queda 1 plaza', default => "quedan $libres plazas" } ?></option>
                    <?php endforeach; ?>
                </select>
                <!-- error del turno -->
                <?php if (isset($errores['turno'])): ?>
                    <p class="error"><?= e($errores['turno']) ?></p>
                <?php endif; ?>
                <!-- párrafo donde JavaScript cuenta las plazas que quedan en el turno elegido -->
                <p id="info-turno" class="info" aria-live="polite"></p>
            </div>
            <button type="submit">Inscribirme</button>
        </form>
    </section>

    <section id="inscritos">
        <h2>Turnos e inscritos</h2>
        <!-- cada turno con sus plazas ocupadas y un enlace a su lista (index.php?turno=...) -->
        <ul class="turnos">
            <?php foreach (TURNOS as $clave => $turno): ?>
                <li>
                    <a href="index.php?turno=<?= urlencode($clave) ?>#inscritos"><?= e($turno['nombre']) ?></a>:
                    <?= count(inscritosEn($inscripciones, $clave)) ?> de <?= $turno['plazas'] ?> plazas ocupadas
                </li>
            <?php endforeach; ?>
        </ul>
        <!-- lista de inscritos del turno elegido, por orden de inscripción (sin los correos: son datos personales) -->
        <?php if ($turnoLista === ''): ?>
            <p>Pulsa en un turno para ver quién está inscrito.</p>
        <?php else: ?>
            <?php $lista = inscritosEn($inscripciones, $turnoLista); ?>
            <h3>Inscritos en «<?= e(TURNOS[$turnoLista]['nombre']) ?>»</h3>
            <?php if (!$lista): ?>
                <p>Todavía no hay nadie inscrito en este turno.</p>
            <?php else: ?>
                <table class="tabla">
                    <thead><tr><th class="num">Nº</th><th>Nombre</th><th>Curso</th></tr></thead>
                    <tbody>
                    <?php foreach ($lista as $n => $inscripcion): ?>
                        <tr>
                            <td class="num"><?= $n + 1 ?></td>
                            <td><?= e($inscripcion['nombre']) ?></td>
                            <td><?= e(CURSOS[$inscripcion['curso']] ?? $inscripcion['curso']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        <?php endif; ?>
    </section>
</main>
<!-- las reglas de config.php para JavaScript (en la constante REGLAS) y el script de la página -->
<script>const REGLAS = <?= $reglasJs ?>;</script>
<script src="inscripcion.js"></script>
</body>
</html>
