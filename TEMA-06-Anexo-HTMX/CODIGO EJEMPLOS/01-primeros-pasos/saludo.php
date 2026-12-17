<?php
/*
 * 01-primeros-pasos/saludo.php
 * Saluda con el nombre recibido. Atiende el GET del botón con hx-include (?nombre=...) y el POST del formulario
 * con hx-post (nombre, idioma y el botón pulsado en $_POST): para PHP son peticiones normales.
 * Todo lo que llega viene del cliente: se comprueba que sea un texto y se escapa con e() al escribirlo.
 */
declare(strict_types=1);

require __DIR__ . '/funciones.php';

$metodo = $_SERVER['REQUEST_METHOD'] === 'POST' ? 'POST' : 'GET';
$datos = $metodo === 'POST' ? $_POST : $_GET;
$nombre = mb_substr(parametro($datos, 'nombre'), 0, 40);
$idioma = parametro($datos, 'idioma') === 'gl' ? 'gl' : 'es';

if ($nombre === '') {
    echo '<p class="error">Escribe tu nombre.</p>';
    exit;
}
// En gallego no se usa el signo de apertura "¡"
$saludo = $idioma === 'gl' ? 'Ola, <strong>' . e($nombre) . '</strong>!' : '¡Hola, <strong>' . e($nombre) . '</strong>!';
?>
<p><?= $saludo ?> <span class="pequeno">(llegó por <?= $metodo ?>: <?= e(urldecode(http_build_query($datos))) ?>)</span></p>
