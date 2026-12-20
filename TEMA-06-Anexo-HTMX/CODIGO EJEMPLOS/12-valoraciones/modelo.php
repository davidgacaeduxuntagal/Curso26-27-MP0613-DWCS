<?php
/*
 * 12-valoraciones/modelo.php
 * Consultas de usuarios, productos y votos (tablas usuarios, productos y votos de la BD "proyecto").
 */
declare(strict_types=1);

/** true si existe el usuario y la contraseña coincide con su hash (guardado con password_hash). */
function usuarioValido(string $usuario, string $pass): bool
{
    $stmt = conexion()->prepare('SELECT pass FROM usuarios WHERE usuario = :u');
    $stmt->execute([':u' => $usuario]);
    $hash = $stmt->fetchColumn();
    return $hash !== false && password_verify($pass, $hash);
}

/** Consulta común: cada producto con su número de votos, la media y el voto del usuario (o NULL). */
const SQL_VALORACIONES = 'SELECT p.id, p.nombre, COUNT(v.id) AS total, COALESCE(AVG(v.cantidad), 0) AS media,
           MAX(CASE WHEN v.idUs = :usuario THEN v.cantidad END) AS mi_voto
    FROM productos p LEFT JOIN votos v ON v.idPr = p.id';

/** @return list<array{id: int, nombre: string, total: int, media: float, mi_voto: ?int}> */
function productosConValoracion(string $usuario): array
{
    $stmt = conexion()->prepare(SQL_VALORACIONES . ' GROUP BY p.id, p.nombre ORDER BY p.id');
    $stmt->execute([':usuario' => $usuario]);
    return array_map('normalizarValoracion', $stmt->fetchAll());
}

/** La valoración de un producto; null si el producto no existe. */
function valoracionProducto(int $id, string $usuario): ?array
{
    $stmt = conexion()->prepare(SQL_VALORACIONES . ' WHERE p.id = :id GROUP BY p.id, p.nombre');
    $stmt->execute([':usuario' => $usuario, ':id' => $id]);
    $fila = $stmt->fetch();
    return $fila === false ? null : normalizarValoracion($fila);
}

/** PDO devuelve los números como texto: se convierten (y mi_voto puede ser NULL). */
function normalizarValoracion(array $f): array
{
    return ['id' => (int) $f['id'], 'nombre' => $f['nombre'], 'total' => (int) $f['total'],
        'media' => (float) $f['media'], 'mi_voto' => $f['mi_voto'] === null ? null : (int) $f['mi_voto']];
}

/**
 * Guarda el voto del usuario. La clave única (idPr, idUs) de la tabla impide dos votos del mismo usuario al
 * mismo producto: con ON DUPLICATE KEY UPDATE, si ya había votado, se CAMBIA su voto.
 * (La otra opción, la del ejemplo de Jaxon, es no permitir cambiarlo: un INSERT normal lanza una
 * PDOException con el código de error 1062 de MySQL / MariaDB, "Duplicate entry", que se captura.)
 */
function guardarVoto(int $idProducto, string $usuario, int $puntos): void
{
    $stmt = conexion()->prepare(
        'INSERT INTO votos (cantidad, idPr, idUs) VALUES (:cantidad, :producto, :usuario)
         ON DUPLICATE KEY UPDATE cantidad = :cantidad_nueva'
    );
    $stmt->execute([':cantidad' => $puntos, ':producto' => $idProducto, ':usuario' => $usuario,
        ':cantidad_nueva' => $puntos]);
}

function contarMisVotos(string $usuario): int
{
    $stmt = conexion()->prepare('SELECT COUNT(*) FROM votos WHERE idUs = :u');
    $stmt->execute([':u' => $usuario]);
    return (int) $stmt->fetchColumn();
}
