<?php
/*
 * 02-intercambios/tapa.php?id=N[&detalle=1]
 * Devuelve UNA FILA <tr> de la tabla de tapas: abierta (con la descripción) o cerrada. El botón la pide con
 * hx-target="closest tr" y hx-swap="outerHTML" (heredados de la <table>): la fila nueva sustituye a la vieja.
 * Con outerHTML la respuesta debe ser el elemento completo, con su id (aquí, tapa-N).
 */
declare(strict_types=1);

require __DIR__ . '/datos.php';

// filter_input: entero >= 1; false si no lo es (abc, 1.5, id[]=1...) y null si no está
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if (!is_int($id) || !isset(TAPAS[$id])) {
    http_response_code(404);
    exit('No existe esa tapa.');
}
echo ($_GET['detalle'] ?? '') === '1' ? filaTapaDetalle($id) : filaTapa($id);
