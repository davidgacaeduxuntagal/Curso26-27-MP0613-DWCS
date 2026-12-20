<?php
/*
 * 02-intercambios/mesa.php?mesa=N
 * UNA respuesta, CUATRO cambios en la página:
 *   - el pedido de la mesa: es el contenido "normal", va al destino del <select> (hx-target="#pedido");
 *   - <span id="mesa-actual" hx-swap-oob="true">: sustituye (outerHTML) al elemento con ese id, en la cabecera;
 *   - <strong id="total-mesa" hx-swap-oob="true">: igual, en el total;
 *   - <ul hx-swap-oob="beforeend:#historial">: AÑADE su contenido (el <li>) al final de #historial.
 * Con Jaxon habrían sido cuatro órdenes: assign, assign, assign y append.
 */
declare(strict_types=1);

require __DIR__ . '/datos.php';

$mesa = $_GET['mesa'] ?? '';
if ($mesa === '') {                            // "— elige —"
    echo '<p>Elige una mesa.</p>';
    echo '<span id="mesa-actual" hx-swap-oob="true">ninguna</span>';
    echo '<strong id="total-mesa" hx-swap-oob="true">', euros(0), '</strong>';
    exit;
}
$mesa = filter_var($mesa, FILTER_VALIDATE_INT);
if (!is_int($mesa) || !isset(MESAS[$mesa])) {
    http_response_code(404);
    exit('No existe esa mesa.');
}
?>
<?= pedidoMesa($mesa) ?>

<span id="mesa-actual" hx-swap-oob="true">Mesa <?= $mesa ?></span>
<strong id="total-mesa" hx-swap-oob="true"><?= euros(totalMesa($mesa)) ?></strong>
<ul hx-swap-oob="beforeend:#historial"><li class="aparece">Mesa <?= $mesa ?> consultada a las <?= hora() ?></li></ul>
