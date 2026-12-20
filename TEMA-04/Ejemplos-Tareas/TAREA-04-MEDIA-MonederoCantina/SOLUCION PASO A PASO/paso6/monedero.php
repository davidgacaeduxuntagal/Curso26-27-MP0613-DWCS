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

// comprar(PDO $pdo, int $idAlumno, int $idProducto, int $cantidad): void -> transacción: bloquear (FOR UPDATE), comprobar stock y saldo, restar los dos y anotar la compra
function comprar(PDO $pdo, int $idAlumno, int $idProducto, int $cantidad): void
{
    if ($cantidad < 1 || $cantidad > CANTIDAD_MAX) {
        throw new InvalidArgumentException("Cantidad fuera de rango: $cantidad");
    }
    try {
        $pdo->beginTransaction();

        // 1) leer el saldo y el producto BLOQUEANDO sus filas (FOR UPDATE): hasta el commit o el rollBack, otra
        //    compra del mismo alumno o del mismo producto espera aquí y no puede usar los mismos euros ni las
        //    mismas unidades (prueba a comprar el último zumo desde dos pestañas a la vez)
        $consulta = $pdo->prepare('SELECT saldo FROM alumnos WHERE id = ? FOR UPDATE');
        $consulta->execute([$idAlumno]);
        $saldo = $consulta->fetchColumn();                   // false si no hay ninguna fila
        if ($saldo === false) {
            throw new CantinaException('Ese alumno no existe');
        }

        $consulta = $pdo->prepare('SELECT nombre, precio, stock FROM productos WHERE id = ? FOR UPDATE');
        $consulta->execute([$idProducto]);
        $producto = $consulta->fetch();
        if ($producto === false) {
            throw new CantinaException('Ese producto no existe');
        }

        // 2) comprobar que hay unidades y dinero: si no, se lanza la excepción y el catch hace el rollBack
        if ($producto['stock'] < $cantidad) {
            throw new SinStockException($producto['nombre'], $producto['stock']);
        }
        // los float no son exactos (0.1 + 0.2 != 0.3): se redondea a céntimos antes de comparar
        $total = round((float) $producto['precio'] * $cantidad, 2);
        if ($total > (float) $saldo) {
            throw new SaldoInsuficienteException(round($total - (float) $saldo, 2));
        }

        // 3) escribir: restar el stock, restar el saldo y anotar el movimiento
        $restarStock = $pdo->prepare('UPDATE productos SET stock = stock - ? WHERE id = ?');
        $restarStock->execute([$cantidad, $idProducto]);

        $restarSaldo = $pdo->prepare('UPDATE alumnos SET saldo = saldo - ? WHERE id = ?');
        $restarSaldo->execute([$total, $idAlumno]);

        $anotar = $pdo->prepare(
            "INSERT INTO movimientos (alumno, tipo, importe, producto, cantidad) VALUES (?, 'compra', ?, ?, ?)");
        $anotar->execute([$idAlumno, $total, $idProducto, $cantidad]);

        $pdo->commit();
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();                                // deshace lo que se hubiera hecho y libera los bloqueos
        }
        throw $e;                                            // la página decide qué mensaje mostrar
    }
}

// resumen(PDO $pdo, int $idAlumno): array -> ['recarga' => [total, veces], 'compra' => [total, veces]] con SUM, COUNT y GROUP BY tipo
function resumen(PDO $pdo, int $idAlumno): array
{
    $consulta = $pdo->prepare(
        'SELECT tipo, SUM(importe) AS total, COUNT(*) AS veces
         FROM movimientos
         WHERE alumno = ?
         GROUP BY tipo');
    $consulta->execute([$idAlumno]);
    // si el alumno no tiene movimientos de un tipo, ese tipo no sale en el resultado: se parte de ceros
    $resumen = ['recarga' => ['total' => 0.0, 'veces' => 0], 'compra' => ['total' => 0.0, 'veces' => 0]];
    foreach ($consulta->fetchAll() as $fila) {
        $resumen[$fila['tipo']] = ['total' => (float) $fila['total'], 'veces' => $fila['veces']];
    }
    return $resumen;
}

// favorito(PDO $pdo, int $idAlumno): ?array -> el producto del que ha comprado más unidades (JOIN, SUM y GROUP BY producto)
function favorito(PDO $pdo, int $idAlumno): ?array
{
    $consulta = $pdo->prepare(
        "SELECT p.nombre, SUM(m.cantidad) AS unidades
         FROM movimientos m JOIN productos p ON p.id = m.producto
         WHERE m.alumno = ? AND m.tipo = 'compra'
         GROUP BY p.id, p.nombre
         ORDER BY unidades DESC, p.nombre
         LIMIT 1");
    $consulta->execute([$idAlumno]);
    return $consulta->fetch() ?: null;
}
