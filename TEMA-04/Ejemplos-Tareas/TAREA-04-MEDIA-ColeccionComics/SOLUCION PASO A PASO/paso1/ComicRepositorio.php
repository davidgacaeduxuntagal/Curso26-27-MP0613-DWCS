<?php
/*
 * ComicRepositorio.php — Todo el acceso a la base de datos
 *  Las páginas no escriben SQL: piden y entregan objetos Comic a esta clase. Todas las sentencias con datos del
 *  usuario son consultas preparadas. Los errores de la base de datos llegan como PDOException.
 */
// TODO: incluir Comic.php

// TODO: class ComicRepositorio: recibe la conexión PDO en el constructor y tiene una función por cada consulta
    // TODO: POR_PAGINA: cómics en cada página del listado
    // TODO: comoComics(PDOStatement $consulta): array -> las filas como objetos Comic (FETCH_CLASS | FETCH_PROPS_LATE)
    // TODO: editoriales(): array -> [id => nombre] ordenadas por nombre (FETCH_KEY_PAIR), para los desplegables
    // TODO: contar(?int $editorial): int -> cuántos cómics hay (de esa editorial, o de todas si es null)
    // TODO: todos(int $pagina, string $orden, ?int $editorial): array -> los cómics de UNA página, con el filtro y el orden pedidos
    // TODO: buscar(int $id): ?Comic -> el cómic con ese id, o null si no existe
    // TODO: parametros(Comic $comic): array -> los valores para los marcadores del INSERT y del UPDATE
    // TODO: crear(Comic $comic): int -> INSERT preparado; devuelve el id nuevo. Un cómic repetido lanza PDOException (1062)
    // TODO: actualizar(Comic $comic): void -> UPDATE preparado de todos los campos del cómic con ese id
    // TODO: borrar(int $id): bool -> DELETE preparado; rowCount() dice si había un cómic con ese id
    // TODO: resumen(): array -> número de cómics, cuántos están leídos y valor total (COUNT y SUM)
