<?php
/*
 * bd.php — Todo el acceso a la base de datos (PDO)
 *  Las páginas no escriben SQL: llaman a estas funciones. Todas las sentencias con datos del usuario son
 *  consultas preparadas. Los errores de la base de datos llegan como PDOException.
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
            // el mensaje dice el motivo (servidor parado, usuario o contraseña incorrectos...) sin mostrar la clave
            errorFatal('No se puede conectar con la base de datos', $e->getMessage());
        }
    }
    return $pdo;
}

// generos(): array -> [código => nombre] para los select, ordenados por nombre
function generos(): array
{
    $consulta = conectar()->query('SELECT cod, nombre FROM generos ORDER BY nombre');
    return $consulta->fetchAll(PDO::FETCH_KEY_PAIR);           // la 1.ª columna es la clave y la 2.ª el valor
}

// buscarLibros(string $texto, string $genero): array -> filtros opcionales combinados con AND (texto en título o autor)
function buscarLibros(string $texto = '', string $genero = ''): array
{
    $condiciones = [];
    $parametros = [];
    if ($texto !== '') {
        // con preparadas reales no se puede repetir un parámetro (:texto dos veces): hacen falta dos nombres.
        // % y _ son comodines de LIKE: si el usuario los escribe, se escapan para buscarlos tal cual
        $patron = '%' . addcslashes($texto, '%_\\') . '%';
        $condiciones[] = '(l.titulo LIKE :texto1 OR l.autor LIKE :texto2)';
        $parametros['texto1'] = $patron;
        $parametros['texto2'] = $patron;
    }
    if ($genero !== '') {
        $condiciones[] = 'l.genero = :genero';
        $parametros['genero'] = $genero;
    }
    $sql = 'SELECT l.id, l.titulo, l.autor, g.nombre AS genero, l.ejemplares, l.disponibles
            FROM libros l JOIN generos g ON g.cod = l.genero';
    if ($condiciones) {
        $sql .= ' WHERE ' . implode(' AND ', $condiciones);
    }
    $sql .= ' ORDER BY l.titulo';
    $consulta = conectar()->prepare($sql);
    $consulta->execute($parametros);
    return $consulta->fetchAll();
}

// libro(int $id): ?array -> todos los datos de un libro con el nombre de su género, o null si no existe
function libro(int $id): ?array
{
    $consulta = conectar()->prepare(
        'SELECT l.*, g.nombre AS nombre_genero FROM libros l JOIN generos g ON g.cod = l.genero WHERE l.id = :id');
    $consulta->execute(['id' => $id]);
    return $consulta->fetch() ?: null;                        // fetch() devuelve false si no hay ninguna fila
}

// insertarLibro(array $libro): int -> INSERT preparado (al darlo de alta, disponibles = ejemplares); devuelve el id nuevo
function insertarLibro(array $libro): int
{
    $pdo = conectar();
    $consulta = $pdo->prepare(
        'INSERT INTO libros (isbn, titulo, autor, genero, anio, ejemplares, disponibles)
         VALUES (:isbn, :titulo, :autor, :genero, :anio, :ejemplares, :disponibles)');
    $consulta->execute([
        'isbn' => $libro['isbn'],
        'titulo' => $libro['titulo'],
        'autor' => $libro['autor'],
        'genero' => $libro['genero'],
        'anio' => $libro['anio'],                             // null si no se sabe: se guarda NULL
        'ejemplares' => $libro['ejemplares'],
        'disponibles' => $libro['ejemplares'],
    ]);
    return (int) $pdo->lastInsertId();
}

// guardarLibro(PDO $pdo, int $id, array $libro, int $disponibles): void -> UPDATE preparado de todos los campos
function guardarLibro(PDO $pdo, int $id, array $libro, int $disponibles): void
{
    $consulta = $pdo->prepare(
        'UPDATE libros SET isbn = :isbn, titulo = :titulo, autor = :autor, genero = :genero, anio = :anio,
                ejemplares = :ejemplares, disponibles = :disponibles
         WHERE id = :id');
    $consulta->execute([
        'isbn' => $libro['isbn'],
        'titulo' => $libro['titulo'],
        'autor' => $libro['autor'],
        'genero' => $libro['genero'],
        'anio' => $libro['anio'],
        'ejemplares' => $libro['ejemplares'],
        'disponibles' => $disponibles,
        'id' => $id,
    ]);
}

// actualizarLibro(int $id, array $libro): ?string -> los disponibles cambian igual que los ejemplares; devuelve un error o null
function actualizarLibro(int $id, array $libro): ?string
{
    $pdo = conectar();
    // en una transacción y bloqueando la fila (FOR UPDATE), para que nadie preste un ejemplar entre la lectura y el UPDATE
    $pdo->beginTransaction();
    try {
        $consulta = $pdo->prepare('SELECT ejemplares, disponibles FROM libros WHERE id = :id FOR UPDATE');
        $consulta->execute(['id' => $id]);
        $actual = $consulta->fetch() ?: null;
        $error = comprobarEjemplares($actual, $libro['ejemplares']);
        if ($error !== null) {
            $pdo->rollBack();
            return $error;
        }
        $prestados = $actual['ejemplares'] - $actual['disponibles'];
        guardarLibro($pdo, $id, $libro, $libro['ejemplares'] - $prestados);
        $pdo->commit();
        return null;
    } catch (PDOException $e) {
        $pdo->rollBack();                // deshace lo hecho y deja la conexión lista para otra transacción
        throw $e;                        // quien llama decide qué mensaje mostrar (ISBN repetido...)
    }
}

// borrarLibro(int $id): bool -> DELETE solo si no tiene ejemplares prestados (disponibles = ejemplares)
function borrarLibro(int $id): bool
{
    // la condición va en el propio DELETE: si alguien presta el libro justo antes, no se borra
    $consulta = conectar()->prepare('DELETE FROM libros WHERE id = :id AND disponibles = ejemplares');
    $consulta->execute(['id' => $id]);
    return $consulta->rowCount() === 1;                       // filas borradas
}

// prestamosActivos(int $idLibro): array -> préstamos sin devolver, con los días que lleva cada uno
function prestamosActivos(int $idLibro): array
{
    $consulta = conectar()->prepare(
        'SELECT id, lector, fecha_prestamo, DATEDIFF(CURDATE(), fecha_prestamo) AS dias
         FROM prestamos
         WHERE libro = :libro AND fecha_devolucion IS NULL
         ORDER BY fecha_prestamo');
    $consulta->execute(['libro' => $idLibro]);
    return $consulta->fetchAll();
}

// prestar(int $idLibro, string $lector): ?string -> transacción: restar un disponible SOLO si queda alguno e insertar el préstamo
function prestar(int $idLibro, string $lector): ?string
{
    $pdo = conectar();
    $pdo->beginTransaction();
    try {
        $restar = $pdo->prepare('UPDATE libros SET disponibles = disponibles - 1 WHERE id = :id AND disponibles > 0');
        $restar->execute(['id' => $idLibro]);
        if ($restar->rowCount() === 0) {          // no queda ninguno (o el libro no existe): no se toca nada
            $pdo->rollBack();
            return 'No quedan ejemplares disponibles';
        }
        $insertar = $pdo->prepare(
            'INSERT INTO prestamos (libro, lector, fecha_prestamo) VALUES (:libro, :lector, CURDATE())');
        $insertar->execute(['libro' => $idLibro, 'lector' => $lector]);
        $pdo->commit();                           // las dos sentencias se confirman a la vez
        return null;
    } catch (PDOException $e) {
        $pdo->rollBack();
        throw $e;
    }
}

// devolver(int $idPrestamo, int $idLibro): ?string -> transacción: cerrar el préstamo SOLO si estaba sin devolver y sumar un disponible
function devolver(int $idPrestamo, int $idLibro): ?string
{
    $pdo = conectar();
    $pdo->beginTransaction();
    try {
        $cerrar = $pdo->prepare(
            'UPDATE prestamos SET fecha_devolucion = CURDATE()
             WHERE id = :id AND libro = :libro AND fecha_devolucion IS NULL');
        $cerrar->execute(['id' => $idPrestamo, 'libro' => $idLibro]);
        if ($cerrar->rowCount() === 0) {          // no existe, es de otro libro o ya estaba devuelto
            $pdo->rollBack();
            return 'Ese préstamo no existe o ya está devuelto';
        }
        $sumar = $pdo->prepare('UPDATE libros SET disponibles = disponibles + 1 WHERE id = :id');
        $sumar->execute(['id' => $idLibro]);
        $pdo->commit();
        return null;
    } catch (PDOException $e) {
        $pdo->rollBack();
        throw $e;
    }
}
