<?php
/*
 * >>> PASO 2 de 6: funciones comunes, mensajes flash y etapa 1 del asistente (datos personales guardados en la sesión) <<<
 *
 * TAREA-05 MEDIA: Inscripción en la carrera solidaria "Rodeira Corre"
 *  - carrera.php: ETAPA 2 del asistente, la distancia, la talla de la camiseta y el dorsal solidario.
 *    Solo se puede entrar si la etapa 1 está hecha; lo elegido se guarda en $_SESSION['inscripcion']['carrera'].
 */

// TODO: control de acceso: sin los datos de la etapa 1 no se puede estar aquí

// TODO: calcular la edad el día de la carrera (de ella dependen las distancias que puede elegir)

// TODO: valores iniciales del formulario: los de la sesión (si vuelve con "Atrás") o los de por defecto

// TODO: si se ha pulsado "Siguiente": recoger y validar la distancia, la talla y el dorsal solidario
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

    <!-- TODO: mensaje flash (si lo hay) -->

    <form method="post" class="card card-body">
        <h2 class="h5">Etapa 2: tu carrera</h2>
        <!-- TODO: quién se inscribe y qué edad tendrá el día de la carrera -->

        <!-- TODO: distancias como radios: las no permitidas para su edad, desactivadas -->

        <!-- TODO: talla de la camiseta (select pegajoso) -->

        <!-- TODO: dorsal solidario (checkbox pegajoso) -->

        <div class="d-flex justify-content-between">
            <a href="index.php" class="btn btn-outline-secondary"><i class="fa-solid fa-arrow-left"></i> Atrás</a>
            <button class="btn btn-success" name="siguiente">Siguiente <i class="fa-solid fa-arrow-right"></i></button>
        </div>
    </form>
</main>
</body>
</html>
