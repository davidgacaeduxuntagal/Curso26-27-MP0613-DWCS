<?php
/*
 * >>> PASO 5 de 6: HX-Trigger stockCambiado: el resumen de la tienda se recarga solo (hx-trigger "from:body" y hx-include) y las filas agotadas en rojo <<<
 *
 * TAREA-06 MEDIA: Stock de la tienda con htmx
 *  public/stock.php: PUT que hace htmx con el botón Guardar (hx-put, hx-include="closest tr": el input de las
 *  unidades y los ocultos producto y tienda). Si las unidades no valen responde 422 con la fila de edición y el
 *  error; si valen, guarda y responde con la fila normal y la cabecera HX-Trigger: stockCambiado.
 */
// arranque y sesión
require __DIR__ . '/../arranque.php';
$usuario = exigirUsuario();

// TODO: solo PUT (405 con Allow), con el token CSRF de la cabecera X-CSRF-Token y con el rol encargado (403)

// leer el cuerpo de la petición PUT (no está en $_POST) y validar el producto y la tienda
$datos = leerCuerpo();
$productoId = leerId($datos['producto'] ?? null);
$tiendaId = leerId($datos['tienda'] ?? null);
if ($productoId === null || $tiendaId === null) {
    terminar(400, 'Petición no válida.');
}
$producto = Stock::producto($productoId, $tiendaId);
if ($producto === null) {
    terminar(404, 'Ese producto o esa tienda no existen.');
}

// validar las unidades (solo cifras, de 0 a 9999): si no valen, 422 y la fila de edición con el error y lo escrito
$texto = is_string($datos['unidades'] ?? null) ? trim($datos['unidades']) : '';
if (!ctype_digit($texto) || strlen($texto) > 4) {
    http_response_code(422);           // htmx solo la intercambia porque lo dice responseHandling (meta htmx-config)
    echo htmlFilaEdicion($producto, $tiendaId, $texto, 'Escribe un número entero de 0 a 9999.');
    exit;
}
$unidades = (int) $texto;

// guardar (si el producto no tenía fila en esa tienda, se crea) y responder con la fila normal
Stock::guardar($productoId, $tiendaId, $unidades);
$producto['unidades'] = $unidades;
// avisar al navegador con un evento: los elementos con hx-trigger="stockCambiado from:body" se recargan
header('HX-Trigger: stockCambiado');
echo htmlFila($producto, $tiendaId, $usuario);
