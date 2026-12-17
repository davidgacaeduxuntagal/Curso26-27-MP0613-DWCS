<?php
/*
 * public/alumno.php: la pantalla del alumno durante la partida. Sus bloques (pregunta y marcador) los dibuja el PHP
 * al cargar la página, con el mismo código que usa pantalla.php para responder a htmx; las respuestas se envían con
 * un POST de htmx a pantalla.php (los botones de las opciones).
 */
// arranque; sin sesión de alumno (o si su jugador ya no existe), a la portada
require __DIR__ . '/../arranque.php';

use QuizAula\Modelo\Jugador;
use QuizAula\Pantalla;
use QuizAula\Sesion;

$jugadorId = Sesion::id(Sesion::ALUMNO);
$jugador = $jugadorId === null ? null : Jugador::buscar($jugadorId);
if ($jugador === null) {
    header('Location: index.php');
    exit;
}
$partida = $jugador->partida();
// los bloques de su pantalla (pregunta y, desde el paso 5, marcador)
$bloques = Pantalla::alumno($jugador);
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QuizAula · Partida</title>
    <link rel="stylesheet" href="estilos.css">
    <!-- htmx 2.0.11 (https://htmx.org, licencia 0BSD): nuestra copia, sin CDN -->
    <script src="js/htmx.min.js"></script>
</head>

<!-- el token CSRF en la cabecera X-CSRF-Token de todas las peticiones de htmx de la página -->
<body hx-headers='<?= e(json_encode(['X-CSRF-Token' => Sesion::token()])) ?>'>
<header class="cabecera">
    <h1>QuizAula</h1>
    <!-- el código de la partida, el alias y el botón Salir (POST de htmx a pantalla.php con accion=salir) -->
    <p>Partida <?= e($partida->codigo) ?> · <strong><?= e($jugador->alias) ?></strong>
        <button type="button" class="secundario" hx-post="pantalla.php" name="accion" value="salir">Salir</button></p>
</header>
<!-- hx-swap="none" (se hereda): las respuestas de pantalla.php llegan fuera de banda, cada bloque a su id -->
<main class="estrecho" id="pantalla" hx-swap="none">
    <?= Pantalla::aviso() ?>
    <section id="pregunta" class="caja">
        <?= $bloques['pregunta'] ?>
    </section>
    <!-- el sondeo: cada 2 s, POST de htmx a pantalla.php con accion=estado y las firmas de sus bloques; 204 si no ha cambiado nada y 286 (deja de preguntar) cuando la partida ha terminado -->
    <form id="sondeo" hx-post="pantalla.php" hx-trigger="every 2s">
        <input type="hidden" name="accion" value="estado">
        <?php foreach ($bloques as $id => $html): ?>
            <?= Pantalla::firma($id, $html) ?>
        <?php endforeach; ?>
    </form>
    <section class="caja">
        <h2>Marcador</h2>
        <div id="marcador">
            <?= $bloques['marcador'] ?>
        </div>
    </section>
</main>
</body>

</html>
