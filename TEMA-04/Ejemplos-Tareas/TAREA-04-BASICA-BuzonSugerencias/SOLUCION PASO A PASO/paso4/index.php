<?php
/*
 * >>> PASO 4 de 4 (ÚLTIMO): SOLUCIÓN COMPLETA <<<
 *
 * TAREA-04 BÁSICA: Buzón de sugerencias del IES de Rodeira
 *  - una sola página que se envía a sí misma por POST: formulario para dejar una sugerencia, listado de las
 *    últimas y un botón "+1" en cada una
 *  - el SQL está en conexion.php (PDO y consultas preparadas); las ayudas, en funciones.php; los datos de
 *    conexión, en config.php. La base de datos se crea con ../buzon.sql
 *  - después de guardar o de votar se redirige (PRG): recargar la página no repite la operación
 */
declare(strict_types=1);

// incluir conexion.php (que a su vez incluye config.php y funciones.php)
require_once __DIR__ . '/conexion.php';

// conectar con la base de datos (una sola conexión para toda la página)
$pdo = conectar();
$aviso = null;                       // error general: no se ha podido guardar, la sugerencia no existe...

// datos del formulario: vacíos al entrar; departamentos de la base de datos para el select
$departamentos = departamentos($pdo);
$datos = ['departamento' => '', 'autor' => '', 'texto' => '', 'valoracion' => ''];
$errores = [];

// botón "Enviar" (POST): leer y validar; si todo es correcto, INSERT preparado y redirigir con el id nuevo (PRG)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['enviar'])) {
    foreach (array_keys($datos) as $campo) {
        $datos[$campo] = entrada($_POST, $campo);
    }
    [$sugerencia, $errores] = validarSugerencia($datos, $departamentos);
    if (!$errores) {
        try {
            $id = insertarSugerencia($pdo, $sugerencia);
            // Post/Redirect/Get: el navegador pide index.php?nueva=N por GET; F5 repite ese GET, no el INSERT
            redirigir("index.php?nueva=$id");
        } catch (PDOException $e) {
            error_log('insertarSugerencia(): ' . $e->getMessage());     // el detalle técnico, al registro
            $aviso = 'No se ha podido guardar la sugerencia. Inténtalo de nuevo más tarde.';
        }
    }
}

// botón "+1" (POST con el id en un campo oculto): validar el id, sumar el voto y comprobar con rowCount() que existía
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['votar'])) {
    $id = idValido($_POST['id'] ?? null);        // el campo oculto se puede manipular: "abc", "999", id[]=1...
    try {
        if ($id !== null && votar($pdo, $id)) {
            redirigir("index.php#sugerencia-$id");   // PRG también aquí: F5 no vuelve a votar
        }
        $aviso = 'La sugerencia no existe';
    } catch (PDOException $e) {
        error_log('votar(): ' . $e->getMessage());
        $aviso = 'No se ha podido registrar el voto. Inténtalo de nuevo más tarde.';
    }
}

// consultar las últimas sugerencias (después de guardar o de votar, para que se vean los cambios)
$sugerencias = ultimasSugerencias($pdo, SUGERENCIAS_LISTADO);

// total de sugerencias que hay en el buzón
$total = totalSugerencias($pdo);

// sugerencia recién creada (?nueva=N): un entero que además esté en el listado, para el mensaje y el resaltado
$nueva = idValido($_GET['nueva'] ?? null);
if ($nueva !== null && !in_array($nueva, array_column($sugerencias, 'id'), true)) {
    $nueva = null;                   // ?nueva=999 (o una sugerencia antigua): no se anuncia nada
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buzón de sugerencias · IES de Rodeira</title>
    <link rel="stylesheet" href="estilos.css">
</head>

<body>
    <header class="cabecera">
        <h1>📮 Buzón de sugerencias</h1>
        <p>IES de Rodeira · Cuéntanos qué mejorarías en el instituto</p>
    </header>

    <main>
        <!-- mensaje "Sugerencia nº X registrada" (después de redirigir) y aviso general -->
        <?php if ($nueva !== null): ?>
            <p class="exito">Sugerencia nº <?= $nueva ?> registrada. ¡Gracias por participar!</p>
        <?php endif; ?>
        <?php if ($aviso !== null): ?>
            <p class="aviso"><?= e($aviso) ?></p>
        <?php endif; ?>

        <!-- formulario POST (a index.php, sin ?nueva): select de departamentos de la BD, autor opcional, texto y valoración 1-5 con radio; pegajoso y con el error de cada campo -->
        <section class="caja">
            <h2>Deja tu sugerencia</h2>
            <form method="post" action="index.php" novalidate>
                <label for="departamento">Departamento</label>
                <select id="departamento" name="departamento">
                    <option value="">Elige un departamento</option>
                    <?php foreach ($departamentos as $codigo => $nombre): ?>
                        <option value="<?= e($codigo) ?>" <?= $codigo === $datos['departamento'] ? 'selected' : '' ?>><?= e($nombre) ?></option>
                    <?php endforeach; ?>
                </select>
                <?= errorCampo($errores, 'departamento') ?>

                <label for="autor">Tu nombre <small>(opcional: si lo dejas en blanco, la sugerencia es anónima)</small></label>
                <input id="autor" name="autor" maxlength="<?= AUTOR_MAX ?>" value="<?= e($datos['autor']) ?>">
                <?= errorCampo($errores, 'autor') ?>

                <label for="texto">Sugerencia <small>(de <?= TEXTO_MIN ?> a <?= TEXTO_MAX ?> caracteres)</small></label>
                <textarea id="texto" name="texto" rows="4" maxlength="<?= TEXTO_MAX ?>"><?= e($datos['texto']) ?></textarea>
                <?= errorCampo($errores, 'texto') ?>

                <fieldset class="valoracion">
                    <legend>Importancia</legend>
                    <?php for ($i = 1; $i <= 5; $i++): ?>
                        <label><input type="radio" name="valoracion" value="<?= $i ?>" <?= $datos['valoracion'] === (string) $i ? 'checked' : '' ?>> <?= estrellas($i) ?></label>
                    <?php endfor; ?>
                </fieldset>
                <?= errorCampo($errores, 'valoracion') ?>

                <button name="enviar">Enviar sugerencia</button>
            </form>
        </section>

        <section>
            <h2>Últimas sugerencias</h2>
            <!-- total de sugerencias del buzón -->
            <p class="total">Hay <?= $total ?> sugerencia<?= $total === 1 ? '' : 's' ?> en el buzón<?= $total > count($sugerencias) ? '; aquí tienes las ' . count($sugerencias) . ' más recientes' : '' ?>.</p>
            <!-- lista de sugerencias (o "Todavía no hay sugerencias"): departamento, estrellas, texto, autor o "Anónimo", fecha y votos -->
            <?php if (!$sugerencias): ?>
                <p>Todavía no hay sugerencias. ¡Anímate a dejar la primera!</p>
            <?php endif; ?>
            <?php foreach ($sugerencias as $s): ?>
                <!-- resaltar la sugerencia recién creada (clase "nueva") -->
                <article id="sugerencia-<?= $s['id'] ?>" class="sugerencia<?= $s['id'] === $nueva ? ' nueva' : '' ?>">
                    <header>
                        <strong><?= e($s['departamento']) ?></strong>
                        <span class="estrellas" title="Importancia: <?= $s['valoracion'] ?> de 5"><?= estrellas($s['valoracion']) ?></span>
                    </header>
                    <p class="texto"><?= nl2br(e($s['texto'])) ?></p>
                    <footer>
                        <span><?= $s['autor'] === null ? '<em>Anónimo</em>' : e($s['autor']) ?></span>
                        · <time datetime="<?= e($s['fecha']) ?>"><?= e(fechaCorta($s['fecha'])) ?></time>
                        · <span class="votos"><?= textoVotos($s['votos']) ?></span>
                        <!-- botón "+1": formulario POST con el id de la sugerencia en un campo oculto -->
                        <form method="post" action="index.php" class="votar">
                            <input type="hidden" name="id" value="<?= $s['id'] ?>">
                            <button name="votar" title="Yo también lo quiero">+1</button>
                        </form>
                    </footer>
                </article>
            <?php endforeach; ?>
        </section>
    </main>

    <footer class="pie">
        IES de Rodeira · La comisión de convivencia revisa las sugerencias cada semana.
    </footer>
</body>

</html>
