<?php
/*
 * bd.php — Todo el acceso a la base de datos (PDO)
 *  El autómata no escribe SQL: sus acciones (AC) y varios de sus predicados (PL) llaman a estas funciones.
 *  Todas las sentencias con datos del usuario son consultas preparadas.
 */
// incluir config.php
require_once __DIR__ . '/config.php';

// conectar(): PDO -> la conexión se crea UNA sola vez; excepciones, fetch asociativo y preparadas reales; si falla, página de error
function conectar(): PDO
{
    static $pdo = null;                  // una variable static conserva su valor entre llamadas
    if ($pdo === null) {
        $dsn = 'mysql:host=' . DB_HOST . ';port=' . DB_PUERTO . ';dbname=' . DB_NOMBRE . ';charset=utf8mb4';
        try {
            $pdo = new PDO($dsn, DB_USUARIO, DB_CLAVE, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,         // cualquier error lanza PDOException
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,    // fetch() devuelve arrays asociativos
                PDO::ATTR_EMULATE_PREPARES => false,                 // el servidor prepara de verdad las consultas
            ]);
        } catch (PDOException $e) {
            errorFatal('No se puede conectar con la base de datos', $e->getMessage());
        }
    }
    return $pdo;
}

// funcionesEnCartel(): array -> las funciones que aún no se han celebrado, con sus butacas libres (LEFT JOIN + GROUP BY)
function funcionesEnCartel(): array
{
    // LEFT JOIN: una función sin ninguna entrada vendida también tiene que salir (COUNT(e.fila) vale 0)
    $sql = 'SELECT f.id, f.obra, f.grupo, f.fecha, f.precio, ' . (FILAS * BUTACAS) . ' - COUNT(e.fila) AS libres
            FROM funciones f LEFT JOIN entradas e ON e.funcion = f.id
            WHERE f.fecha > NOW()
            GROUP BY f.id, f.obra, f.grupo, f.fecha, f.precio
            ORDER BY f.fecha';
    return conectar()->query($sql)->fetchAll();
}

// funcion(int $id): ?array -> una función con "libres" y "futura" (1 si no se ha celebrado), o null si no existe
function funcion(int $id): ?array
{
    $consulta = conectar()->prepare(
        'SELECT f.id, f.obra, f.grupo, f.fecha, f.precio, f.fecha > NOW() AS futura,
                ' . (FILAS * BUTACAS) . ' - (SELECT COUNT(*) FROM entradas e WHERE e.funcion = f.id) AS libres
         FROM funciones f WHERE f.id = :id');
    $consulta->execute(['id' => $id]);
    return $consulta->fetch() ?: null;                        // fetch() devuelve false si no hay ninguna fila
}

// butacasOcupadas(int $funcion): array -> ["1-4", "1-5"...]: las butacas vendidas de una función
function butacasOcupadas(int $funcion): array
{
    $consulta = conectar()->prepare("SELECT CONCAT(fila, '-', butaca) FROM entradas WHERE funcion = :funcion");
    $consulta->execute(['funcion' => $funcion]);
    return $consulta->fetchAll(PDO::FETCH_COLUMN);            // un array con la primera columna de cada fila
}

// vender(array $funcion, array $butacas, string $nombre, string $email): ?int -> TRANSACCIÓN: la compra y una entrada por butaca; null si alguna ya estaba vendida
function vender(array $funcion, array $butacas, string $nombre, string $email): ?int
{
    $pdo = conectar();
    $pdo->beginTransaction();
    try {
        $compra = $pdo->prepare('INSERT INTO compras (funcion, nombre, email, total) VALUES (:funcion, :nombre, :email, :total)');
        $compra->execute([
            'funcion' => $funcion['id'],
            'nombre' => $nombre,
            'email' => $email,
            'total' => number_format($funcion['precio'] * count($butacas), 2, '.', ''),
        ]);
        $id = (int) $pdo->lastInsertId();
        $entrada = $pdo->prepare('INSERT INTO entradas (funcion, fila, butaca, compra) VALUES (:funcion, :fila, :butaca, :compra)');
        foreach ($butacas as $butaca) {                       // la misma consulta preparada, una vez por butaca
            [$fila, $numero] = explode('-', $butaca);
            $entrada->execute(['funcion' => $funcion['id'], 'fila' => $fila, 'butaca' => $numero, 'compra' => $id]);
        }
        $pdo->commit();                                       // todo o nada: la compra y TODAS sus entradas
        return $id;
    } catch (PDOException $e) {
        $pdo->rollBack();                                     // deshace la compra y las entradas ya insertadas
        if (($e->errorInfo[1] ?? 0) === 1062) {               // 1062: clave primaria repetida = butaca ya vendida
            return null;
        }
        throw $e;                                             // cualquier otro error no es cosa nuestra
    }
}

// compra(int $id): ?array -> la compra con los datos de su función y sus butacas (["2-3", "2-4"]), o null
function compra(int $id): ?array
{
    $consulta = conectar()->prepare(
        'SELECT c.id, c.nombre, c.email, c.total, f.obra, f.grupo, f.fecha, f.fecha > NOW() AS futura
         FROM compras c JOIN funciones f ON f.id = c.funcion WHERE c.id = :id');
    $consulta->execute(['id' => $id]);
    $compra = $consulta->fetch();
    if ($compra === false) {
        return null;
    }
    $consulta = conectar()->prepare("SELECT CONCAT(fila, '-', butaca) FROM entradas WHERE compra = :id ORDER BY fila, butaca");
    $consulta->execute(['id' => $id]);
    $compra['butacas'] = $consulta->fetchAll(PDO::FETCH_COLUMN);
    return $compra;
}

// anular(int $id): void -> borra la compra; sus entradas se borran solas (ON DELETE CASCADE)
function anular(int $id): void
{
    $consulta = conectar()->prepare('DELETE FROM compras WHERE id = :id');
    $consulta->execute(['id' => $id]);
}
