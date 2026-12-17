<?php
/*
 * >>> PASO 6 de 6 (ÚLTIMO): SOLUCIÓN COMPLETA <<<
 *
 * TAREA-05 MEDIA: Inscripción en la carrera solidaria "Rodeira Corre"
 *  - index.php: ETAPA 1 del asistente, los datos personales. Si son correctos se guardan en
 *    $_SESSION['inscripcion']['datos'] y se pasa a carrera.php.
 */
declare(strict_types=1);
require __DIR__ . '/comun.php';

// recoger el mensaje flash que haya dejado otra página
$mensaje = sacarMensaje();
$errores = [];
// ¿recordamos a este corredor? (cookie)
$recordado = corredorRecordado();

// valores iniciales del formulario: los de la sesión (si vuelve con "Atrás") o vacíos
$datos = $_SESSION['inscripcion']['datos'] ?? ['nombre' => '', 'apellidos' => '', 'email' => '', 'nacimiento' => ''];
// si no hay nada en la sesión pero lo recordamos, rellenar con los datos de la cookie
if (!isset($_SESSION['inscripcion']['datos']) && $recordado !== null) {
    $datos = $recordado + ['nacimiento' => ''];
}

// si se ha pulsado "Siguiente": recoger y validar los datos
if (isset($_POST['siguiente'])) {
    $datos = [
        'nombre'     => campo('nombre'),
        'apellidos'  => campo('apellidos'),
        'email'      => campo('email'),
        'nacimiento' => campo('nacimiento'),
    ];

    // nombre y apellidos: solo letras, espacios, guiones y apóstrofos
    if (!preg_match("/^[\p{L} '-]{2,40}$/u", $datos['nombre'])) {
        $errores['nombre'] = 'El nombre debe tener entre 2 y 40 letras.';
    }
    if (!preg_match("/^[\p{L} '-]{2,60}$/u", $datos['apellidos'])) {
        $errores['apellidos'] = 'Los apellidos deben tener entre 2 y 60 letras.';
    }
    if (filter_var($datos['email'], FILTER_VALIDATE_EMAIL) === false) {
        $errores['email'] = 'El correo electrónico no es válido.';
    }

    // fecha de nacimiento: formato AAAA-MM-DD (el que envía <input type="date">) y edad entre 6 y 99 años
    $fecha = DateTime::createFromFormat('!Y-m-d', $datos['nacimiento']);
    if ($fecha === false || $fecha->format('Y-m-d') !== $datos['nacimiento']) {
        $errores['nacimiento'] = 'Escribe una fecha de nacimiento válida.';
    } else {
        // comprobar la edad el día de la carrera
        $edad = edadEnLaCarrera($datos['nacimiento']);
        if ($edad < 6 || $edad > 99) {
            $errores['nacimiento'] = "Para correr hay que tener entre 6 y 99 años el día de la carrera (tendrías $edad).";
        }
    }

    // sin errores: guardar en la sesión y pasar a la etapa 2 del asistente
    if (!$errores) {
        $_SESSION['inscripcion']['datos'] = $datos;
        irA('carrera.php');
    }
}

// inscripciones ya confirmadas en esta sesión y su total
$confirmadas = $_SESSION['confirmadas'] ?? [];
$total = array_sum(array_column($confirmadas, 'precio'));
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Rodeira Corre - Tus datos</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>
<body class="bg-light">
<main class="container py-4" style="max-width: 720px">
    <h1 class="h3 text-success"><i class="fa-solid fa-person-running"></i> Rodeira Corre 2026</h1>
    <p class="text-muted">Carrera solidaria del IES de Rodeira - 22 de noviembre de 2026</p>

    <!-- barra de progreso del asistente -->
    <div class="progress mb-3" role="progressbar" aria-label="Progreso de la inscripción">
        <div class="progress-bar bg-success" style="width: 33%">Etapa 1 de 3: tus datos</div>
    </div>

    <!-- mensaje flash (si lo hay) -->
    <?php if ($mensaje !== null): ?>
        <div class="alert alert-<?= e($mensaje['tipo']) ?>"><?= e($mensaje['texto']) ?></div>
    <?php endif; ?>

    <!-- saludo al corredor recordado y botón para olvidarlo -->
    <?php if ($recordado !== null): ?>
        <div class="alert alert-info d-flex justify-content-between align-items-center">
            <span><i class="fa-solid fa-hand"></i> Hola de nuevo, <?= e($recordado['nombre']) ?>.</span>
            <form method="post" action="cancelar.php" class="m-0">
                <button class="btn btn-sm btn-outline-secondary" name="accion" value="olvidar">
                    No soy <?= e($recordado['nombre']) ?>: olvidar mis datos
                </button>
            </form>
        </div>
    <?php endif; ?>

    <form method="post" class="card card-body" novalidate>
        <h2 class="h5">Etapa 1: tus datos</h2>
        <!-- campos pegajosos con su mensaje de error: nombre, apellidos, correo y fecha de nacimiento -->
        <?php
        $campos = [
            'nombre'     => ['Nombre', 'text', 'fa-user'],
            'apellidos'  => ['Apellidos', 'text', 'fa-user'],
            'email'      => ['Correo electrónico', 'email', 'fa-envelope'],
            'nacimiento' => ['Fecha de nacimiento', 'date', 'fa-cake-candles'],
        ];
        ?>
        <?php foreach ($campos as $campo => [$etiqueta, $tipo, $icono]): ?>
            <div class="mb-3">
                <label for="<?= $campo ?>" class="form-label"><i class="fa-solid <?= $icono ?>"></i> <?= $etiqueta ?></label>
                <input type="<?= $tipo ?>" id="<?= $campo ?>" name="<?= $campo ?>" value="<?= e($datos[$campo]) ?>"
                       class="form-control<?= isset($errores[$campo]) ? ' is-invalid' : '' ?>">
                <?php if (isset($errores[$campo])): ?>
                    <div class="invalid-feedback"><?= e($errores[$campo]) ?></div>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
        <div>
            <button class="btn btn-success" name="siguiente">Siguiente <i class="fa-solid fa-arrow-right"></i></button>
        </div>
    </form>

    <!-- inscripciones confirmadas en esta sesión, total y botón para terminar -->
    <?php if ($confirmadas): ?>
        <h2 class="h5 mt-4">Inscripciones confirmadas en esta sesión</h2>
        <table class="table table-sm bg-white">
            <thead><tr><th>Código</th><th>Corredor</th><th>Distancia</th><th class="text-end">Precio</th></tr></thead>
            <tbody>
            <?php foreach ($confirmadas as $c): ?>
                <tr>
                    <td><?= e($c['codigo']) ?></td>
                    <td><?= e($c['corredor']) ?></td>
                    <td><?= e(DISTANCIAS[$c['distancia']]['nombre']) ?></td>
                    <td class="text-end"><?= euros($c['precio']) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
            <tfoot><tr><th colspan="3">Total a pagar el día de la carrera</th><th class="text-end"><?= euros($total) ?></th></tr></tfoot>
        </table>
        <p class="text-muted">Puedes inscribir a otra persona rellenando de nuevo el formulario.</p>
        <form method="post" action="cancelar.php">
            <button class="btn btn-outline-danger" name="accion" value="cerrar">
                <i class="fa-solid fa-right-from-bracket"></i> Terminar y cerrar la sesión
            </button>
        </form>
    <?php endif; ?>
</main>
</body>
</html>
