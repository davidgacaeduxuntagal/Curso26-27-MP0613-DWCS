<?php
/*
 * >>> PASO 4 de 6: editar las unidades en la fila: hx-get devuelve la fila con el input, hx-put la guarda (php://input) y el error 422 se ve dentro de la fila (responseHandling) <<<
 *
 * TAREA-06 MEDIA: Stock de la tienda con htmx
 *  public/fila.php: GET que hace htmx con los botones Editar y Cancelar. Devuelve UNA fila de la tabla: la normal
 *  o, con modo=editar, la de edición (con el <input type="number">). Como los botones llevan
 *  hx-target="closest tr" y hx-swap="outerHTML", esta fila sustituye a la fila entera de la página.
 */
// arranque y sesión
require __DIR__ . '/../arranque.php';
$usuario = exigirUsuario();

// leer y validar el producto, la tienda y el modo (ver o editar): todo lo que llega viene del cliente
$productoId = leerId($_GET['producto'] ?? null);
$tiendaId = leerId($_GET['tienda'] ?? null);
$modo = $_GET['modo'] ?? 'ver';
if ($productoId === null || $tiendaId === null || !in_array($modo, ['ver', 'editar'], true)) {
    terminar(400, 'Petición no válida.');
}
$producto = Stock::producto($productoId, $tiendaId);
if ($producto === null) {
    terminar(404, 'Ese producto o esa tienda no existen.');
}

// TODO: la fila de edición, solo para el rol encargado (aunque no vea el botón, cualquiera puede pedir la URL)

// la fila pedida, escrita con las mismas funciones que la tabla
if ($modo === 'editar') {
    echo htmlFilaEdicion($producto, $tiendaId, (string) $producto['unidades'], null);
} else {
    echo htmlFila($producto, $tiendaId, $usuario);
}
