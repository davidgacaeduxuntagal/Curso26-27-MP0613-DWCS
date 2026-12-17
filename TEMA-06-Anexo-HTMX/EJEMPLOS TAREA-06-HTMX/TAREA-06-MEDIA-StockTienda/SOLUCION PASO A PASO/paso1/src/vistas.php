<?php
/*
 * src/vistas.php: funciones de vista. Cada trozo de HTML que se repite (el formulario de login, la tabla, una fila,
 * la fila de edición, el resumen) se escribe UNA sola vez aquí: lo usan las páginas completas y las respuestas a
 * htmx, así que una fila se pinta igual al cargar la página que al guardarla. Todo lo que viene de la base de
 * datos o del usuario se escapa con e().
 * Cada función usa ob_start() / ob_get_clean(): el HTML se escribe como en una plantilla y se devuelve como texto.
 * Dentro de las plantillas los comentarios son de PHP, no de HTML: así no viajan en cada fila de los fragmentos.
 */
// TODO: función precio(string $pvp): string -> '270.00' => '270,00 €'

// TODO: función htmlFormLogin(string $usuario, string $error): string -> el formulario de entrada (pegajoso) con su error

// TODO: función htmlZonaStock(array $tienda, ?array $familia, array $productos, Usuario $usuario): string -> la tabla (o el aviso si no hay productos)

// TODO: función htmlFila(array $p, int $tienda, Usuario $usuario): string -> <tr id="stock-19"> con las celdas del producto, todo escapado

// TODO: función htmlFilaEdicion(array $p, int $tienda, string $valor, ?string $error): string -> la fila con el input de las unidades, el error y los botones Guardar y Cancelar

// TODO: función htmlResumen(array $tienda, array $resumen): string -> el contenido del resumen: unidades en total y productos agotados
