<?php
/*
 * 04-formularios-validacion/metodos.php
 * hx-put, hx-patch y hx-delete: la "nota del día" del Bar Baio se sustituye (PUT), se marca como importante
 * (PATCH) o se borra (DELETE) con peticiones a nota.php. Debajo se ve lo que ha llegado al servidor:
 * con PUT y PATCH, $_POST está vacío y los datos están en el cuerpo (php://input).
 * Estos métodos solo los puede enviar JavaScript (un <form> HTML solo sabe GET y POST): esta página no funciona
 * sin JavaScript. Para las tareas, mejor POST para cambiar datos (y DELETE si encaja).
 *
 * Token CSRF: hx-headers en el <body> añade la cabecera X-CSRF-Token a TODAS las peticiones de htmx de la
 * página (los elementos lo heredan). json_encode para escribir el JSON y e() porque va dentro de un atributo.
 *
 * Cómo probarlo: en la carpeta CODIGO EJEMPLOS, php -S localhost:8000
 * y abre http://localhost:8000/04-formularios-validacion/metodos.php
 * F12 > Red: mira el método de cada petición, la cabecera X-CSRF-Token y la "Carga útil" (Payload).
 */
declare(strict_types=1);

require __DIR__ . '/funciones.php';
require __DIR__ . '/parciales/nota.php';

iniciarSesion();
$nota = array_key_exists('nota', $_SESSION) ? $_SESSION['nota'] : NOTA_INICIAL;
$cabeceras = json_encode(['X-CSRF-Token' => tokenCsrf()], JSON_THROW_ON_ERROR);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="htmx-config" content='{"responseHandling":[{"code":"204","swap":false},{"code":"[23]..","swap":true},{"code":"422","swap":true},{"code":"[45]..","swap":false,"error":true}]}'>
    <title>PUT, PATCH y DELETE con htmx</title>
    <link rel="stylesheet" href="estilos.css">
    <!-- htmx 2.0.11 (https://htmx.org, licencia 0BSD) -->
    <script src="js/htmx.min.js"></script>
</head>
<body hx-headers="<?= e($cabeceras) ?>">
<header class="cabecera"><strong>PUT, PATCH y DELETE</strong><a href="./">Volver</a></header>
<main>
    <h1>La nota del día</h1>
    <section>
        <div id="nota" class="resultado"><?= pintarNota($nota) ?></div>

        <label for="texto">Nuevo texto:</label>
        <input type="text" id="texto" name="texto" maxlength="100" value="Hoy hay filloas de postre.">
        <!-- PUT con el campo de hx-include. Los botones no están en un <form>: solo envían lo que se les dice -->
        <button hx-put="nota.php" hx-include="#texto" hx-target="#nota">Sustituir (PUT)</button>
        <!-- PATCH con un valor fijo: hx-vals (JSON) -->
        <button hx-patch="nota.php" hx-vals='{"importante": "1"}' hx-target="#nota">Importante (PATCH)</button>
        <button class="secundario" hx-patch="nota.php" hx-vals='{"importante": "0"}' hx-target="#nota">Normal (PATCH)</button>
        <!-- DELETE: los valores de hx-vals viajan en la URL (?motivo=...), no en el cuerpo -->
        <button class="peligro" hx-delete="nota.php" hx-vals='{"motivo": "fin del día"}' hx-target="#nota"
                hx-confirm="¿Borrar la nota del día?">Borrar (DELETE)</button>
    </section>

    <h2>Lo que ha llegado al servidor</h2>
    <table id="recibido"><tr><td>Pulsa un botón.</td></tr></table>
</main>
</body>
</html>
