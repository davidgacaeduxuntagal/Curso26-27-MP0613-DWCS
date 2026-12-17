<?php
/*
 * >>> PASO 1 de 4: descomposición del problema (solo TODOs y esqueleto HTML, sin código PHP ni JavaScript) <<<
 *
 * TAREA-06 BÁSICA: Inscripción en el obradoiro de robótica
 *  - index.php: formulario de inscripción (POST a sí mismo) y lista de inscritos de un turno (GET ?turno=lunes).
 *  - La validación buena es la del servidor: validarInscripcion() y, antes de guardar, plazas y correo repetido.
 *    La del navegador (atributos HTML5 e inscripcion.js) solo ayuda a rellenar: se puede saltar.
 *  - Las inscripciones se guardan en datos/inscripciones.json; comprobar.php las consulta para el AJAX.
 */
// TODO: tipos estrictos y ficheros comunes: las reglas (config.php) y las funciones auxiliares (funciones.php)

// TODO: sesión, solo para el mensaje flash que se enseña después de la redirección (y se borra)

// TODO: leer las inscripciones del fichero (si está roto: un mensaje sin detalles técnicos y terminar)

// TODO: valores del formulario (vacíos la primera vez) y errores de cada campo

// TODO: si llega el formulario (POST): validar en el servidor todo lo que llega, aunque el navegador ya lo haya comprobado
    // TODO: si es correcto: comprobar OTRA VEZ plazas y correo repetido (lo que dijo el AJAX ya puede haber cambiado), guardar y redirigir (PRG)

// TODO: turno cuya lista de inscritos se quiere ver (?turno=lunes); si no es uno de los turnos, ninguno

// TODO: reglas para JavaScript: las mismas constantes, en JSON seguro dentro de <script> (JSON_HEX_*: sin < > & ' ")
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
    <!-- TODO: mensaje de la petición anterior (flash): se ve una sola vez -->

    <section>
        <h2>Inscripción</h2>
        <p>Rellena tus datos y elige un turno. Cada persona se puede inscribir en <strong>un solo turno</strong>.</p>
        <!-- TODO: error general (no se ha podido guardar) -->
        <!-- TODO: formulario con la URL de comprobar.php en un atributo data-* (JavaScript la lee con dataset) -->
        <form method="post" action="index.php" id="inscripcion">
            <div class="campo">
                <label for="nombre">Nombre y apellidos</label>
                <!-- TODO: campo pegajoso (con lo que se escribió) y límites de config.php como atributos HTML5; debajo, su error -->
                <input type="text" id="nombre" name="nombre">
            </div>
            <div class="campo">
                <label for="correo">Correo electrónico</label>
                <!-- TODO: campo pegajoso de tipo email con maxlength y pattern de config.php; debajo, su error -->
                <input type="email" id="correo" name="correo">
                <!-- TODO: párrafo donde JavaScript dice si el correo ya está inscrito (aria-live: lo leen los lectores de pantalla) -->
            </div>
            <div class="campo">
                <label for="curso">Curso</label>
                <select id="curso" name="curso" required>
                    <option value="">Elige tu curso</option>
                    <!-- TODO: una opción por cada curso de CURSOS (seleccionada la que se eligió) -->
                </select>
                <!-- TODO: error del curso -->
            </div>
            <div class="campo">
                <label for="turno">Turno</label>
                <select id="turno" name="turno" required>
                    <option value="">Elige un turno</option>
                    <!-- TODO: una opción por cada turno de TURNOS (seleccionada la que se eligió) -->
                        <!-- TODO: con las plazas que quedan (así se ven también sin JavaScript) -->
                </select>
                <!-- TODO: error del turno -->
                <!-- TODO: párrafo donde JavaScript cuenta las plazas que quedan en el turno elegido -->
            </div>
            <button type="submit">Inscribirme</button>
        </form>
    </section>

    <section id="inscritos">
        <h2>Turnos e inscritos</h2>
        <!-- TODO: cada turno con sus plazas ocupadas y un enlace a su lista (index.php?turno=...) -->
        <!-- TODO: lista de inscritos del turno elegido, por orden de inscripción (sin los correos: son datos personales) -->
    </section>
</main>
<!-- TODO: las reglas de config.php para JavaScript (en la constante REGLAS) y el script de la página -->
</body>
</html>
