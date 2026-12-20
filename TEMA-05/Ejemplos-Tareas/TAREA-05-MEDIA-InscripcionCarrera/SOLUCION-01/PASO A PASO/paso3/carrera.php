<?php
/*
 * >>> PASO 3 de 6: etapa 2 del asistente: control de acceso, edad, distancias permitidas y validación <<<
 *
 * TAREA-05 MEDIA: Inscripción en la carrera solidaria "Rodeira Corre"
 *  - carrera.php: ETAPA 2 del asistente, la distancia, la talla de la camiseta y el dorsal solidario.
 *    Solo se puede entrar si la etapa 1 está hecha; lo elegido se guarda en $_SESSION['inscripcion']['carrera'].
 */
declare(strict_types=1);
require __DIR__ . '/comun.php';

// control de acceso: sin los datos de la etapa 1 no se puede estar aquí
if (!isset($_SESSION['inscripcion']['datos'])) {
    guardarMensaje('warning', 'Primero tienes que rellenar tus datos.');
    irA('index.php');
}

// calcular la edad el día de la carrera (de ella dependen las distancias que puede elegir)
$datos = $_SESSION['inscripcion']['datos'];
$edad = edadEnLaCarrera($datos['nacimiento']);
$mensaje = sacarMensaje();       // p. ej. el aviso de resumen.php si se entra allí sin elegir la carrera
$errores = [];

// valores iniciales del formulario: los de la sesión (si vuelve con "Atrás") o los de por defecto
$carrera = $_SESSION['inscripcion']['carrera'] ?? ['distancia' => '', 'talla' => 'M', 'solidario' => false];

// si se ha pulsado "Siguiente": recoger y validar la distancia, la talla y el dorsal solidario
if (isset($_POST['siguiente'])) {
    $carrera = [
        'distancia' => campo('distancia'),
        'talla'     => campo('talla'),
        'solidario' => isset($_POST['solidario']),      // un checkbox sin marcar no se envía
    ];

    // la distancia debe existir Y estar permitida para su edad (los radios desactivados se pueden "activar")
    if (!isset(DISTANCIAS[$carrera['distancia']])) {
        $errores['distancia'] = 'Elige una distancia.';
    } elseif (!distanciaPermitida($carrera['distancia'], $edad)) {
        $errores['distancia'] = 'Esa distancia no está permitida para tu edad.';
    }
    if (!in_array($carrera['talla'], TALLAS, true)) {
        $errores['talla'] = 'Elige una talla de la lista.';
    }

    // sin errores: guardar en la sesión y pasar al resumen
    if (!$errores) {
        $_SESSION['inscripcion']['carrera'] = $carrera;
        irA('resumen.php');
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Rodeira Corre - Tu carrera</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>
<body class="bg-light">
<main class="container py-4" style="max-width: 720px">
    <h1 class="h3 text-success"><i class="fa-solid fa-person-running"></i> Rodeira Corre 2026</h1>
    <p class="text-muted">Carrera solidaria del IES de Rodeira - 22 de noviembre de 2026</p>

    <div class="progress mb-3" role="progressbar" aria-label="Progreso de la inscripción">
        <div class="progress-bar bg-success" style="width: 66%">Etapa 2 de 3: tu carrera</div>
    </div>

    <!-- mensaje flash (si lo hay) -->
    <?php if ($mensaje !== null): ?>
        <div class="alert alert-<?= e($mensaje['tipo']) ?>"><?= e($mensaje['texto']) ?></div>
    <?php endif; ?>

    <form method="post" class="card card-body">
        <h2 class="h5">Etapa 2: tu carrera</h2>
        <!-- quién se inscribe y qué edad tendrá el día de la carrera -->
        <p><?= e($datos['nombre'] . ' ' . $datos['apellidos']) ?> - tendrás <strong><?= $edad ?> años</strong> el día de la carrera.</p>

        <!-- distancias como radios: las no permitidas para su edad, desactivadas -->
        <fieldset class="mb-3">
            <legend class="fs-6"><i class="fa-solid fa-route"></i> Distancia</legend>
            <?php foreach (DISTANCIAS as $clave => $d): ?>
                <?php $permitida = distanciaPermitida($clave, $edad); ?>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="distancia" id="d<?= $clave ?>" value="<?= $clave ?>"
                        <?= $carrera['distancia'] === $clave ? 'checked' : '' ?> <?= $permitida ? '' : 'disabled' ?>>
                    <label class="form-check-label<?= $permitida ? '' : ' text-muted' ?>" for="d<?= $clave ?>">
                        <?= e($d['nombre']) ?> - <?= $d['precio'] > 0 ? number_format($d['precio'], 2, ',', '.') . ' €' : 'gratis' ?>
                        (de <?= $d['edad_min'] ?> a <?= $d['edad_max'] ?> años)<?= $permitida ? '' : ' - no disponible para tu edad' ?>
                    </label>
                </div>
            <?php endforeach; ?>
            <?php if (isset($errores['distancia'])): ?>
                <div class="text-danger small"><?= e($errores['distancia']) ?></div>
            <?php endif; ?>
        </fieldset>

        <!-- talla de la camiseta (select pegajoso) -->
        <div class="mb-3">
            <label for="talla" class="form-label"><i class="fa-solid fa-shirt"></i> Talla de la camiseta</label>
            <select id="talla" name="talla" class="form-select<?= isset($errores['talla']) ? ' is-invalid' : '' ?>">
                <?php foreach (TALLAS as $talla): ?>
                    <option <?= $carrera['talla'] === $talla ? 'selected' : '' ?>><?= $talla ?></option>
                <?php endforeach; ?>
            </select>
            <?php if (isset($errores['talla'])): ?>
                <div class="invalid-feedback"><?= e($errores['talla']) ?></div>
            <?php endif; ?>
        </div>

        <!-- dorsal solidario (checkbox pegajoso) -->
        <div class="form-check mb-3">
            <input class="form-check-input" type="checkbox" name="solidario" id="solidario" <?= $carrera['solidario'] ? 'checked' : '' ?>>
            <label class="form-check-label" for="solidario">
                <i class="fa-solid fa-heart text-danger"></i> Dorsal solidario: añade <?= number_format(SUPLEMENTO_SOLIDARIO, 2, ',', '.') ?> € para la protectora de animales
            </label>
        </div>

        <div class="d-flex justify-content-between">
            <a href="index.php" class="btn btn-outline-secondary"><i class="fa-solid fa-arrow-left"></i> Atrás</a>
            <button class="btn btn-success" name="siguiente">Siguiente <i class="fa-solid fa-arrow-right"></i></button>
        </div>
    </form>
</main>
</body>
</html>
