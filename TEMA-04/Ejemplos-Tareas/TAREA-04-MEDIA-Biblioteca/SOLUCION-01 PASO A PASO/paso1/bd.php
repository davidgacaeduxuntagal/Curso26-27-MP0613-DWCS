<?php
/*
 * bd.php — Todo el acceso a la base de datos (PDO)
 *  Las páginas no escriben SQL: llaman a estas funciones. Todas las sentencias con datos del usuario son
 *  consultas preparadas. Los errores de la base de datos llegan como PDOException.
 */
// TODO: incluir config.php

// TODO: conectar(): PDO -> la conexión se crea UNA sola vez; excepciones, fetch asociativo y preparadas reales; si falla, página de error

// TODO: generos(): array -> [código => nombre] para los select, ordenados por nombre

// TODO: buscarLibros(string $texto, string $genero): array -> filtros opcionales combinados con AND (texto en título o autor)

// TODO: libro(int $id): ?array -> todos los datos de un libro con el nombre de su género, o null si no existe

// TODO: insertarLibro(array $libro): int -> INSERT preparado (al darlo de alta, disponibles = ejemplares); devuelve el id nuevo

// TODO: guardarLibro(PDO $pdo, int $id, array $libro, int $disponibles): void -> UPDATE preparado de todos los campos

// TODO: actualizarLibro(int $id, array $libro): ?string -> los disponibles cambian igual que los ejemplares; devuelve un error o null
    // TODO: en una transacción y bloqueando la fila (FOR UPDATE), para que nadie preste un ejemplar entre la lectura y el UPDATE

// TODO: borrarLibro(int $id): bool -> DELETE solo si no tiene ejemplares prestados (disponibles = ejemplares)

// TODO: prestamosActivos(int $idLibro): array -> préstamos sin devolver, con los días que lleva cada uno

// TODO: prestar(int $idLibro, string $lector): ?string -> transacción: restar un disponible SOLO si queda alguno e insertar el préstamo

// TODO: devolver(int $idPrestamo, int $idLibro): ?string -> transacción: cerrar el préstamo SOLO si estaba sin devolver y sumar un disponible
