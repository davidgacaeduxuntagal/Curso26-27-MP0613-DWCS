<?php
/*
 * >>> PASO 1 de 6: descomposición del problema (solo TODOs, sin código PHP) <<<
 *
 * TAREA-05 MEDIA: Inscripción en la carrera solidaria "Rodeira Corre"
 *  - index.php: ETAPA 1 del asistente, los datos personales. Si son correctos se guardan en
 *    $_SESSION['inscripcion']['datos'] y se pasa a carrera.php.
 */

// TODO: recoger el mensaje flash que haya dejado otra página
// TODO: ¿recordamos a este corredor? (cookie)

// TODO: valores iniciales del formulario: los de la sesión (si vuelve con "Atrás") o vacíos
// TODO: si no hay nada en la sesión pero lo recordamos, rellenar con los datos de la cookie

// TODO: si se ha pulsado "Siguiente": recoger y validar los datos
        // TODO: comprobar la edad el día de la carrera

// TODO: inscripciones ya confirmadas en esta sesión y su total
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

    <!-- TODO: mensaje flash (si lo hay) -->

    <!-- TODO: saludo al corredor recordado y botón para olvidarlo -->

    <form method="post" class="card card-body" novalidate>
        <h2 class="h5">Etapa 1: tus datos</h2>
        <!-- TODO: campos pegajosos con su mensaje de error: nombre, apellidos, correo y fecha de nacimiento -->
        <div>
            <button class="btn btn-success" name="siguiente">Siguiente <i class="fa-solid fa-arrow-right"></i></button>
        </div>
    </form>

    <!-- TODO: inscripciones confirmadas en esta sesión, total y botón para terminar -->
</main>
</body>
</html>
