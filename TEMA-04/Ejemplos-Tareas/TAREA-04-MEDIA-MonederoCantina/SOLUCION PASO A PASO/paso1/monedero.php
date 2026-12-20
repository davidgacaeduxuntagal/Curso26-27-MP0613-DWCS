<?php
/*
 * monedero.php — Todo el SQL de la aplicación
 *  Cada función recibe la conexión ($pdo) como primer parámetro. Las que modifican datos (recargar y comprar)
 *  hacen todo su trabajo dentro de una transacción: o se guardan todos los cambios (commit) o ninguno
 *  (rollBack). Si algo no se puede hacer, lanzan una excepción y quien las llama decide qué mensaje mostrar.
 */

// TODO: incluir excepciones.php (las funciones que modifican datos lanzan excepciones propias)

// TODO: alumnos(PDO $pdo): array -> todo el alumnado con su saldo, ordenado por nombre

// TODO: alumno(PDO $pdo, int $id): ?array -> los datos de un alumno, o null si no existe

// TODO: productos(PDO $pdo): array -> [id => producto] con precio y stock, ordenados por nombre

// TODO: movimientos(PDO $pdo, int $idAlumno): array -> los últimos MOVIMIENTOS_FICHA, con el nombre del producto (LEFT JOIN: las recargas no tienen)

// TODO: recargar(PDO $pdo, int $idAlumno, float $importe): void -> transacción: sumar el importe al saldo y anotar la recarga

// TODO: comprar(PDO $pdo, int $idAlumno, int $idProducto, int $cantidad): void -> transacción: bloquear (FOR UPDATE), comprobar stock y saldo, restar los dos y anotar la compra

// TODO: resumen(PDO $pdo, int $idAlumno): array -> ['recarga' => [total, veces], 'compra' => [total, veces]] con SUM, COUNT y GROUP BY tipo

// TODO: favorito(PDO $pdo, int $idAlumno): ?array -> el producto del que ha comprado más unidades (JOIN, SUM y GROUP BY producto)
