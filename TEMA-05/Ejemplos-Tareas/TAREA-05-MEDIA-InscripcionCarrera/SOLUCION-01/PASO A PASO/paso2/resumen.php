<?php
/*
 * >>> PASO 2 de 6: funciones comunes, mensajes flash y etapa 1 del asistente (datos personales guardados en la sesión) <<<
 *
 * TAREA-05 MEDIA: Inscripción en la carrera solidaria "Rodeira Corre"
 *  - resumen.php: ETAPA 3 del asistente. Muestra todo lo elegido y el precio; al confirmar se borra el
 *    asistente de la sesión y se vuelve a index.php con el código de inscripción.
 */

// TODO: control de acceso: hay que haber hecho las etapas 1 y 2

// TODO: leer el asistente de la sesión y calcular la edad y el precio

// TODO: si se ha pulsado "Confirmar": generar el código, avisar y vaciar el asistente
    // TODO: si lo permite, recordar sus datos en una cookie (antes de cualquier salida: va en la cabecera)
    // TODO: añadir la inscripción a la lista de confirmadas de esta sesión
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
        <!-- TODO: tabla con los datos de la etapa 1, lo elegido en la etapa 2 y el precio -->

        <form method="post">
            <!-- TODO: casilla para permitir que recordemos sus datos (consentimiento para la cookie) -->
            <div class="d-flex justify-content-between">
                <a href="carrera.php" class="btn btn-outline-secondary"><i class="fa-solid fa-arrow-left"></i> Atrás</a>
                <button class="btn btn-success" name="confirmar"><i class="fa-solid fa-check"></i> Confirmar inscripción</button>
            </div>
        </form>
        <!-- TODO: botón para cancelar la inscripción (borra el asistente de la sesión) -->
    </div>
</main>
</body>
</html>
