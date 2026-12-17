<?php
/*
 * vistas.php — El HTML de los resultados. Cada trozo lo pinta UNA función, que usan tanto la página entera
 * (index.php) como las respuestas a htmx (buscar.php): la tabla sale igual de las dos formas.
 */
// TODO: cargar las funciones (e(), la configuración)

// TODO: función resumen(array $filtros, int $total): string -> «40 libros.», «2 libros con «rivas».», «No hay libros que coincidan con «…».»

// TODO: función pintarResultados(array $filtros, int $total, array $libros): void -> lo que va DENTRO de #resultados: el resumen y la tabla, o el aviso si no hay libros
        // TODO: al final de la tabla, la fila con «Cargar más» (si quedan libros)

// TODO: función pintarFilas(array $libros): void -> una fila <tr> por libro (todo escapado con e())

// TODO: función urlBusqueda(string $pagina, array $filtros, int $numero): string -> «index.php?q=...&genero=...&pagina=3» (http_build_query codifica los valores)

// TODO: función pintarCargarMas(array $filtros, int $total): void -> la fila con el enlace a la página siguiente; con htmx, la fila se sustituye a sí misma (outerHTML) por las 10 filas siguientes y su propio «Cargar más»
