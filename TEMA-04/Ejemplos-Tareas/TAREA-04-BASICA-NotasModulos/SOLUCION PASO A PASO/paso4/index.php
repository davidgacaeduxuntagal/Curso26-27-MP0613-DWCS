<?php
/*
 * >>> PASO 4 de 4 (ÚLTIMO): SOLUCIÓN COMPLETA <<<
 *
 * TAREA-04 BÁSICA: Notas de los módulos del ciclo DAW
 *  - index.php: formulario GET (módulo y evaluación); muestra las notas de los alumnos y las estadísticas
 *  - conexion.php: conectar() con mysqli; consultas.php: todo el SQL, con consultas preparadas;
 *    funciones.php: e() y las ayudas para escribir las notas; config.php: datos de conexión y reglas fijas
 *  - la base de datos se crea con ../notas.sql
 */
declare(strict_types=1);

// incluir conexion.php, consultas.php y funciones.php
require_once __DIR__ . '/conexion.php';
require_once __DIR__ . '/consultas.php';
require_once __DIR__ . '/funciones.php';

// entrada de datos: módulo y evaluación elegidos en el formulario (GET)
$codigo = parametro('modulo');
$evaluacion = parametro('evaluacion');
$enviado = isset($_GET['modulo']);       // la primera vez que se abre la página todavía no se ha elegido nada
$modulos = [];
$errores = [];
$errorBD = '';
// las notas que se van a mostrar (vacío mientras no se elija un módulo válido)
$notas = [];
// las estadísticas del módulo (null si no hay notas)
$estadisticas = null;

// conectar y leer de la base de datos dentro de try/catch: si falla (mysqli_sql_exception), un mensaje amable y sin detalles técnicos
try {
    $bd = conectar();

    // leer los módulos de la base de datos (para el select y para validar)
    $modulos = modulos($bd);

    // validar lo elegido: el módulo debe existir en la base de datos y la evaluación debe ser 1, 2, 3 o final
    if ($enviado) {
        if (!isset($modulos[$codigo])) {
            $errores[] = 'Elige un módulo de la lista.';
        }
        // '1' encuentra la clave 1 de EVALUACIONES; '01', '4' o 'FINAL' no existen
        if (!isset(EVALUACIONES[$evaluacion])) {
            $errores[] = 'Elige una evaluación de la lista (1.ª, 2.ª, 3.ª o final).';
        }
    }

    // si lo elegido es correcto, leer las notas de los alumnos del módulo en esa evaluación
    if ($enviado && !$errores) {
        $notas = notas($bd, $codigo, $evaluacion);
        // y, si hay notas, calcular sus estadísticas con funciones agregadas
        if ($notas) {
            $estadisticas = estadisticas($bd, $codigo, $evaluacion);
        }
    }
    // cerrar la conexión (opcional: PHP la cierra al terminar el script)
    $bd->close();
} catch (mysqli_sql_exception $e) {
    // El mensaje técnico (servidor, usuario, SQL...) solo va al registro de errores de PHP, nunca a la página
    error_log('Notas DAW: ' . $e->getMessage());
    $errorBD = 'Ahora mismo no se pueden consultar las notas. Inténtalo de nuevo más tarde.';
}

// ¿se muestra el resultado? Solo si se ha elegido algo, es correcto y la base de datos ha respondido
$mostrar = $enviado && !$errores && $errorBD === '';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Notas del ciclo DAW · IES de Rodeira</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
<header>
    <h1>Notas del ciclo DAW</h1>
    <p>IES de Rodeira · Consulta de calificaciones por módulo y evaluación</p>
</header>
<main>
    <!-- mensaje de error de la base de datos -->
    <?php if ($errorBD !== ''): ?>
        <p class="aviso error"><?= e($errorBD) ?></p>
    <?php endif; ?>

    <!-- errores de validación -->
    <?php foreach ($errores as $error): ?>
        <p class="aviso error"><?= e($error) ?></p>
    <?php endforeach; ?>

    <?php if ($errorBD === ''): ?>
    <form method="get" class="filtro">
        <label>Módulo
            <select name="modulo">
                <option value="">Elige un módulo</option>
                <!-- una opción por módulo de la base de datos; queda marcada la elegida -->
                <?php foreach ($modulos as $m): ?>
                    <option value="<?= e($m['codigo']) ?>"<?= $m['codigo'] === $codigo ? ' selected' : '' ?>><?= e($m['codigo'] . ' · ' . $m['nombre'] . ' (' . $m['curso'] . '.º)') ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <label>Evaluación
            <select name="evaluacion">
                <!-- una opción por evaluación (EVALUACIONES de config.php); queda marcada la elegida -->
                <?php foreach (EVALUACIONES as $valor => $texto): ?>
                    <option value="<?= e((string) $valor) ?>"<?= (string) $valor === $evaluacion ? ' selected' : '' ?>><?= e($texto) ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <button>Ver notas</button>
    </form>
    <?php endif; ?>

    <!-- resultado: el módulo elegido (código, nombre, curso y horas) y la evaluación -->
    <?php if ($mostrar): ?>
        <?php $modulo = $modulos[$codigo]; ?>
        <section class="resultado">
            <h2><?= e($modulo['codigo'] . ' · ' . $modulo['nombre']) ?></h2>
            <p class="detalle"><?= e($modulo['curso']) ?>.º curso · <?= e($modulo['horas']) ?> horas · <strong><?= e(EVALUACIONES[$evaluacion]) ?></strong></p>

            <!-- tabla de notas: alumno (apellidos, nombre), nota ("NP" si es NULL) y aprobado / suspenso / no presentado -->
            <?php if (!$notas): ?>
                <p class="aviso">Todavía no hay notas de esta evaluación en este módulo.</p>
            <?php else: ?>
                <table class="notas">
                    <caption><?= count($notas) ?> alumnos, por orden alfabético de apellidos</caption>
                    <thead>
                        <tr><th>Alumno/a</th><th>Nota</th><th>Resultado</th></tr>
                    </thead>
                    <tbody>
                    <?php foreach ($notas as $fila): ?>
                        <?php $clase = calificacion($fila['nota']); ?>
                        <tr class="<?= e($clase) ?>"><td><?= e($fila['apellidos'] . ', ' . $fila['nombre']) ?></td><td class="nota"><?= formatearNota($fila['nota']) ?></td><td><?= e(CALIFICACIONES[$clase]) ?></td></tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>

            <!-- estadísticas del módulo (calculadas en la base de datos con COUNT, AVG, MAX, MIN y SUM) -->
            <?php if ($estadisticas !== null): ?>
                <h3>Estadísticas del módulo</h3>
                <!-- los números enteros se escriben tal cual: no pueden contener HTML -->
                <dl class="estadisticas">
                    <div><dt>Alumnos</dt><dd><?= $estadisticas['alumnos'] ?></dd></div>
                    <div><dt>Presentados</dt><dd><?= $estadisticas['presentados'] ?></dd></div>
                    <div><dt>No presentados</dt><dd><?= $estadisticas['no_presentados'] ?></dd></div>
                    <div class="aprobado"><dt>Aprobados</dt><dd><?= $estadisticas['aprobados'] ?></dd></div>
                    <div class="suspenso"><dt>Suspensos</dt><dd><?= $estadisticas['presentados'] - $estadisticas['aprobados'] ?></dd></div>
                    <div><dt>Media</dt><dd><?= formatearNota($estadisticas['media'], '—') ?></dd></div>
                    <div><dt>Nota máxima</dt><dd><?= formatearNota($estadisticas['maxima'], '—') ?></dd></div>
                    <div><dt>Nota mínima</dt><dd><?= formatearNota($estadisticas['minima'], '—') ?></dd></div>
                </dl>
                <p class="nota-pie">La media, la nota máxima y la mínima son las de los alumnos presentados: un NP no cuenta como un 0.</p>
            <?php endif; ?>
        </section>
    <?php endif; ?>
</main>
<footer>
    <p>CFGS Desarrollo de Aplicaciones Web · IES de Rodeira</p>
</footer>
</body>
</html>
