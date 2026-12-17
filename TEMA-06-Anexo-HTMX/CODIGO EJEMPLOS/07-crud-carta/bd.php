<?php
/*
 * 07-crud-carta/bd.php
 * La carta del Bar Baio en SQLite (extensión pdo_sqlite, incluida en PHP): un fichero, sin servidor de base
 * de datos. Si el fichero no existe, se crea con datos/carta-inicial.sql.
 * El fichero está en la carpeta datos/ (el servidor web necesita permiso de escritura en ella) o en la que diga
 * la variable de entorno CARTA_DIR (las pruebas automáticas la usan para no tocar la de aquí).
 */
declare(strict_types=1);

function conexion(): PDO
{
    static $pdo = null;
    if ($pdo === null) {
        $carpeta = getenv('CARTA_DIR') ?: __DIR__ . '/datos';
        $fichero = $carpeta . '/carta.sqlite';
        $nueva = !is_file($fichero);                 // hay que mirarlo ANTES: new PDO('sqlite:...') crea el fichero vacío
        $pdo = new PDO('sqlite:' . $fichero, null, null, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
        if ($nueva) {
            $pdo->beginTransaction();
            $pdo->exec((string) file_get_contents(__DIR__ . '/datos/carta-inicial.sql'));
            $pdo->commit();
        }
    }
    return $pdo;
}

function platos(): array
{
    return conexion()->query('SELECT id, nombre, categoria, precio FROM platos ORDER BY id')->fetchAll();
}

function plato(int $id): ?array
{
    $consulta = conexion()->prepare('SELECT id, nombre, categoria, precio FROM platos WHERE id = :id');
    $consulta->execute([':id' => $id]);
    $fila = $consulta->fetch();
    return $fila === false ? null : $fila;
}

function contarPlatos(): int
{
    return (int) conexion()->query('SELECT COUNT(*) FROM platos')->fetchColumn();
}

/** Inserta y devuelve el plato con su id. Lanza PDOException 23000 si el nombre ya existe (UNIQUE). */
function insertarPlato(array $plato): array
{
    $consulta = conexion()->prepare('INSERT INTO platos (nombre, categoria, precio) VALUES (:n, :c, :p)');
    $consulta->execute([':n' => $plato['nombre'], ':c' => $plato['categoria'], ':p' => $plato['precio']]);
    return ['id' => (int) conexion()->lastInsertId()] + $plato;
}

function actualizarPlato(int $id, array $plato): void
{
    $consulta = conexion()->prepare('UPDATE platos SET nombre = :n, categoria = :c, precio = :p WHERE id = :id');
    $consulta->execute([':n' => $plato['nombre'], ':c' => $plato['categoria'], ':p' => $plato['precio'], ':id' => $id]);
}

/** true si había un plato con ese id. */
function borrarPlato(int $id): bool
{
    $consulta = conexion()->prepare('DELETE FROM platos WHERE id = :id');
    $consulta->execute([':id' => $id]);
    return $consulta->rowCount() === 1;
}
