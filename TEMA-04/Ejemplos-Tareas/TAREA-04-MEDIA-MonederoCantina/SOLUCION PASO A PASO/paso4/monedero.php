<?php
/*
 * monedero.php — Todo el SQL de la aplicación
 *  Cada función recibe la conexión ($pdo) como primer parámetro. Las que modifican datos (recargar y comprar)
 *  hacen todo su trabajo dentro de una transacción: o se guardan todos los cambios (commit) o ninguno
 *  (rollBack). Si algo no se puede hacer, lanzan una excepción y quien las llama decide qué mensaje mostrar.
 */
declare(strict_types=1);

// incluir excepciones.php (las funciones que modifican datos lanzan excepciones propias)
require_once __DIR__ . '/excepciones.php';

// alumnos(PDO $pdo): array -> todo el alumnado con su saldo, ordenado por nombre
function alumnos(PDO $pdo): array
{
    return $pdo->query('SELECT id, nombre, curso, saldo FROM alumnos ORDER BY nombre')->fetchAll();
}

// alumno(PDO $pdo, int $id): ?array -> los datos de un alumno, o null si no existe
function alumno(PDO $pdo, int $id): ?array
{
    $consulta = $pdo->prepare('SELECT id, nombre, curso, saldo FROM alumnos WHERE id = ?');
    $consulta->execute([$id]);
    return $consulta->fetch() ?: null;                       // fetch() devuelve false si no hay ninguna fila
}

// productos(PDO $pdo): array -> [id => producto] con precio y stock, ordenados por nombre
function productos(PDO $pdo): array
{
    $filas = $pdo->query('SELECT id, nombre, precio, stock FROM productos ORDER BY nombre')->fetchAll();
    return array_column($filas, null, 'id');                 // el id de cada fila pasa a ser su clave
}

// movimientos(PDO $pdo, int $idAlumno): array -> los últimos MOVIMIENTOS_FICHA, con el nombre del producto (LEFT JOIN: las recargas no tienen)
function movimientos(PDO $pdo, int $idAlumno): array
{
    $consulta = $pdo->prepare(
        'SELECT m.fecha, m.tipo, m.importe, m.cantidad, p.nombre AS producto
         FROM movimientos m LEFT JOIN productos p ON p.id = m.producto
         WHERE m.alumno = :alumno
         ORDER BY m.fecha DESC, m.id DESC
         LIMIT :limite');
    $consulta->bindValue(':alumno', $idAlumno, PDO::PARAM_INT);
    $consulta->bindValue(':limite', MOVIMIENTOS_FICHA, PDO::PARAM_INT);   // LIMIT necesita un entero
    $consulta->execute();
    return $consulta->fetchAll();
}

// recargar(PDO $pdo, int $idAlumno, float $importe): void -> transacción: sumar el importe al saldo y anotar la recarga
function recargar(PDO $pdo, int $idAlumno, float $importe): void
{
    if ($importe < RECARGA_MIN || $importe > RECARGA_MAX) {
        // no debería pasar (la página ya lo ha validado), pero la función no se fía de quien la llama
        throw new InvalidArgumentException("Importe de recarga fuera de rango: $importe");
    }
    try {
        $pdo->beginTransaction();                            // desde aquí, nada es definitivo hasta el commit()

        $sumar = $pdo->prepare('UPDATE alumnos SET saldo = saldo + ? WHERE id = ?');
        $sumar->execute([$importe, $idAlumno]);
        if ($sumar->rowCount() === 0) {                      // ninguna fila cambiada: ese alumno no existe
            throw new CantinaException('Ese alumno no existe');
        }

        $anotar = $pdo->prepare("INSERT INTO movimientos (alumno, tipo, importe) VALUES (?, 'recarga', ?)");
        $anotar->execute([$idAlumno, $importe]);

        $pdo->commit();                                      // las dos sentencias se confirman a la vez
    } catch (Throwable $e) {
        // cualquier problema (nuestra excepción o una PDOException): se deshace lo hecho y se relanza
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        throw $e;
    }
}

// TODO: comprar(PDO $pdo, int $idAlumno, int $idProducto, int $cantidad): void -> transacción: bloquear (FOR UPDATE), comprobar stock y saldo, restar los dos y anotar la compra

// TODO: resumen(PDO $pdo, int $idAlumno): array -> ['recarga' => [total, veces], 'compra' => [total, veces]] con SUM, COUNT y GROUP BY tipo

// TODO: favorito(PDO $pdo, int $idAlumno): ?array -> el producto del que ha comprado más unidades (JOIN, SUM y GROUP BY producto)
