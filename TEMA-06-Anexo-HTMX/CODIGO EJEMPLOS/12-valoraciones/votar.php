<?php
/*
 * 12-valoraciones/votar.php
 * POST producto=N&puntos=P (de hx-vals) — guarda el voto del usuario de la sesión y devuelve:
 *   1. las estrellas del producto con el voto marcado (sustituyen al <div class="estrellas"> del botón);
 *   2. fuera de banda, <span id="media-N" hx-swap-oob="true"> con la media nueva;
 *   3. fuera de banda, <span id="mis-votos" hx-swap-oob="true"> con el número de productos valorados.
 *
 * Reglas (cualquiera puede fabricar esta petición sin pasar por la página):
 *   - sin sesión: 401 + HX-Redirect: login.php;   - sin token CSRF: 403;   - solo POST: 405;
 *   - producto: entero >= 1 que exista (404 si no existe); puntos: entero de 1 a 5 (422 si no);
 *   - un voto por usuario y producto: clave única (idPr, idUs) + INSERT ... ON DUPLICATE KEY UPDATE.
 */
declare(strict_types=1);

require __DIR__ . '/funciones.php';
require __DIR__ . '/modelo.php';
require __DIR__ . '/vistas.php';

exigirPost();
$usuario = exigirSesion();
comprobarCsrf();

$producto = filter_input(INPUT_POST, 'producto', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$puntos = filter_input(INPUT_POST, 'puntos', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 5]]);
if (!is_int($producto) || !is_int($puntos)) {
    http_response_code(422);
    exit('Datos del voto no válidos.');
}

try {
    if (valoracionProducto($producto, $usuario) === null) {
        http_response_code(404);
        exit('Ese producto no existe.');
    }
    guardarVoto($producto, $usuario, $puntos);
    $valoracion = valoracionProducto($producto, $usuario);       // la media la calcula el servidor
    $misVotos = contarMisVotos($usuario);
} catch (PDOException $ex) {
    error_log('votar.php: ' . $ex->getMessage());
    http_response_code(500);
    exit('No se ha podido guardar el voto.');
}

echo vistaEstrellas($valoracion, 'Voto guardado');
echo vistaMedia($valoracion, oob: true);
echo vistaMisVotos($misVotos, oob: true);
