<?php
/*
 * 13-tarea-valoraciones/include/votar.php
 * Jaxon de las valoraciones: miVoto() guarda un voto y pintarEstrellas() redibuja las estrellas de un producto.
 * Las dos son void: escriben sus órdenes en la respuesta de Jaxon (jaxon()->getResponse()) y "return;" solo
 * termina antes. Lo incluye listado.php.
 *
 * Reglas de seguridad (cualquiera puede fabricar una petición de Jaxon sin pasar por la página):
 *  - el usuario que vota sale SIEMPRE de la sesión, nunca de un parámetro enviado por el navegador;
 *  - cada función comprueba que hay sesión;
 *  - los parámetros se validan (producto existente, puntos de 1 a 5) y la tabla tiene una clave única
 *    (idPr, idUs) por si dos peticiones llegan a la vez.
 */
declare(strict_types=1);

require __DIR__ . '/arranque.php';

use Clases\Producto;
use Clases\Voto;
use Jaxon\Jaxon;
use function Jaxon\jaxon;

/** HTML de la valoración de un producto: "N valoraciones." y las estrellas de la media (con media estrella). */
function estrellasHtml(int $idProducto): string
{
    ['total' => $total, 'media' => $media] = (new Voto())->resumen($idProducto);
    if ($total === 0) {
        return 'Sin valorar';
    }
    $enteras = (int) floor($media);
    $html = $total . ($total === 1 ? ' valoración ' : ' valoraciones ')
        . str_repeat('<i class="fa-solid fa-star"></i>', $enteras);
    if ($media - $enteras >= 0.5) {
        $html .= '<i class="fa-solid fa-star-half-stroke"></i>';
    }
    return $html . ' <small>(' . e(number_format($media, 1, ',', '')) . ')</small>';
}

/**
 * Entero entre $min y $max recibido del navegador, o false. Los argumentos de Jaxon llegan con su tipo JSON:
 * se comprueba primero el tipo, porque filter_var() aceptaría también true (como 1) y 2.0 (como 2).
 */
function enteroValido(mixed $valor, int $min, int $max = PHP_INT_MAX): int|false
{
    if (!is_int($valor) && !is_string($valor)) {
        return false;
    }
    return filter_var($valor, FILTER_VALIDATE_INT, ['options' => ['min_range' => $min, 'max_range' => $max]]);
}

/** Guarda el voto del usuario de la sesión. Si todo va bien, llama a votoValido() de votar.js. */
function miVoto(mixed $idProducto, mixed $puntos): void
{
    $resp = jaxon()->getResponse();
    $usuario = $_SESSION['usu'] ?? null;
    if ($usuario === null) {
        $resp->redirect('login.php');            // sesión caducada o petición sin login
        return;
    }
    $idProducto = enteroValido($idProducto, 1);
    $puntos = enteroValido($puntos, 1, 5);
    if ($idProducto === false || $puntos === false) {
        $resp->alert('Datos del voto no válidos.');
        return;
    }
    try {
        if (!(new Producto())->existe($idProducto)) {
            $resp->alert('Ese producto no existe.');
            return;
        }
        $voto = new Voto();
        if (!$voto->puedeVotar($usuario, $idProducto)) {
            $resp->alert('Ya has votado ese producto.');
            return;
        }
        $voto->crear($idProducto, $usuario, $puntos);
    } catch (PDOException $ex) {
        error_log('miVoto: ' . $ex->getMessage());
        $resp->alert('No se ha podido guardar el voto.');
        return;
    }
    // "Devolvemos" datos a JavaScript: votoValido({pro: 1}) pedirá a su vez las estrellas nuevas
    $resp->call('votoValido', ['pro' => $idProducto]);
}

/** Redibuja la valoración de un producto (la media la calcula el servidor: no se fía de la del navegador). */
function pintarEstrellas(mixed $idProducto): void
{
    $resp = jaxon()->getResponse();
    if (!isset($_SESSION['usu'])) {
        $resp->redirect('login.php');
        return;
    }
    $idProducto = enteroValido($idProducto, 1);
    if ($idProducto === false) {
        return;                                   // nada que pintar
    }
    try {
        $resp->assign("votos_$idProducto", 'innerHTML', estrellasHtml($idProducto));
    } catch (PDOException $ex) {
        error_log('pintarEstrellas: ' . $ex->getMessage());
    }
}

$jaxon = jaxon();
$jaxon->register(Jaxon::CALLABLE_FUNCTION, 'miVoto');
$jaxon->register(Jaxon::CALLABLE_FUNCTION, 'pintarEstrellas');

return $jaxon;
