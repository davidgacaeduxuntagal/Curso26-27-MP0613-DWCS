<?php
/*
 * >>> PASO 6 de 6 (ÚLTIMO): SOLUCIÓN COMPLETA <<<
 *
 * TAREA-05 MEDIA: Inscripción en la carrera solidaria "Rodeira Corre"
 *  - resumen.php: ETAPA 3 del asistente. Muestra todo lo elegido y el precio; al confirmar se borra el
 *    asistente de la sesión y se vuelve a index.php con el código de inscripción.
 */
declare(strict_types=1);
require __DIR__ . '/comun.php';

// control de acceso: hay que haber hecho las etapas 1 y 2
if (!isset($_SESSION['inscripcion']['datos'])) {
    guardarMensaje('warning', 'Primero tienes que rellenar tus datos.');
    irA('index.php');
}
if (!isset($_SESSION['inscripcion']['carrera'])) {
    guardarMensaje('warning', 'Primero tienes que elegir tu carrera.');
    irA('carrera.php');
}

// leer el asistente de la sesión y calcular la edad y el precio
$datos = $_SESSION['inscripcion']['datos'];
$carrera = $_SESSION['inscripcion']['carrera'];
$edad = edadEnLaCarrera($datos['nacimiento']);
$precio = precio($carrera);

// si se ha pulsado "Confirmar": generar el código, avisar y vaciar el asistente
if (isset($_POST['confirmar'])) {
    $codigo = 'RC-' . strtoupper(bin2hex(random_bytes(3)));     // p. ej. RC-3FA09C

    // si lo permite, recordar sus datos en una cookie (antes de cualquier salida: va en la cabecera)
    if (isset($_POST['recordar'])) {
        $recuerdo = ['nombre' => $datos['nombre'], 'apellidos' => $datos['apellidos'], 'email' => $datos['email']];
        setcookie(COOKIE_CORREDOR, json_encode($recuerdo), [
            'expires'  => time() + DIAS_COOKIE * 24 * 60 * 60,
            'httponly' => true,           // JavaScript no puede leerla
            'samesite' => 'Lax',
        ]);
    }

    // añadir la inscripción a la lista de confirmadas de esta sesión
    $_SESSION['confirmadas'][] = [
        'codigo'    => $codigo,
        'corredor'  => $datos['nombre'] . ' ' . $datos['apellidos'],
        'distancia' => $carrera['distancia'],
        'precio'    => $precio,
    ];

    unset($_SESSION['inscripcion']);      // el asistente empieza de cero (y no se puede confirmar dos veces)
    guardarMensaje('success', "¡Inscripción confirmada! Tu código es $codigo. Te esperamos el 22 de noviembre.");
    irA('index.php');
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Rodeira Corre - Resumen</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>
<body class="bg-light">
<main class="container py-4" style="max-width: 720px">
    <h1 class="h3 text-success"><i class="fa-solid fa-person-running"></i> Rodeira Corre 2026</h1>
    <p class="text-muted">Carrera solidaria del IES de Rodeira - 22 de noviembre de 2026</p>

    <div class="progress mb-3" role="progressbar" aria-label="Progreso de la inscripción">
        <div class="progress-bar bg-success" style="width: 100%">Etapa 3 de 3: resumen</div>
    </div>

    <div class="card card-body">
        <h2 class="h5">Etapa 3: revisa tu inscripción</h2>
        <!-- tabla con los datos de la etapa 1, lo elegido en la etapa 2 y el precio -->
        <table class="table">
            <tr><th>Corredor</th><td><?= e($datos['nombre'] . ' ' . $datos['apellidos']) ?></td></tr>
            <tr><th>Correo</th><td><?= e($datos['email']) ?></td></tr>
            <tr><th>Edad el día de la carrera</th><td><?= $edad ?> años</td></tr>
            <tr><th>Distancia</th><td><?= e(DISTANCIAS[$carrera['distancia']]['nombre']) ?></td></tr>
            <tr><th>Camiseta</th><td>Talla <?= e($carrera['talla']) ?></td></tr>
            <tr><th>Dorsal solidario</th><td><?= $carrera['solidario'] ? 'Sí (+' . euros(SUPLEMENTO_SOLIDARIO) . ')' : 'No' ?></td></tr>
            <tr class="table-success"><th>Precio</th><td><strong><?= euros($precio) ?></strong></td></tr>
        </table>

        <form method="post">
            <!-- casilla para permitir que recordemos sus datos (consentimiento para la cookie) -->
            <div class="form-check mb-3">
                <input class="form-check-input" type="checkbox" name="recordar" id="recordar">
                <label class="form-check-label" for="recordar">
                    Recordar mi nombre y mi correo en este navegador durante <?= DIAS_COOKIE ?> días
                </label>
            </div>
            <div class="d-flex justify-content-between">
                <a href="carrera.php" class="btn btn-outline-secondary"><i class="fa-solid fa-arrow-left"></i> Atrás</a>
                <button class="btn btn-success" name="confirmar"><i class="fa-solid fa-check"></i> Confirmar inscripción</button>
            </div>
        </form>
        <!-- botón para cancelar la inscripción (borra el asistente de la sesión) -->
        <form method="post" action="cancelar.php" class="mt-3">
            <button class="btn btn-link text-danger p-0" name="accion" value="cancelar">Cancelar la inscripción</button>
        </form>
    </div>
</main>
</body>
</html>
