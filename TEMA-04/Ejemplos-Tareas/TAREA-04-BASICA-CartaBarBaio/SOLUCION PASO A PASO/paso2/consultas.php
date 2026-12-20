<?php
/*
 * consultas.php — Las consultas de la carta (solo lectura)
 *  Reciben la conexión y devuelven arrays: no escriben HTML. Si algo falla, la PDOException sube hasta index.php.
 */
declare(strict_types=1);

// TODO: categorias(PDO $pdo): array -> [id => nombre] de todas las categorías en el orden de la carta (para el select y para validar)

// TODO: buscarPlatos(PDO $pdo, ?int $categoria, bool $soloVegetarianos, ?float $precioMax): array -> platos disponibles con los filtros (null o false = sin ese filtro), en el orden de la carta
function buscarPlatos(PDO $pdo, ?int $categoria, bool $soloVegetarianos, ?float $precioMax): array
{
    // provisional: toda la carta disponible, todavía sin filtros. Sin datos del usuario, basta con query()
    $sql = 'SELECT p.nombre, p.descripcion, p.precio, p.vegetariano, c.nombre AS categoria
            FROM platos p JOIN categorias c ON c.id = p.categoria
            WHERE p.disponible = 1
            ORDER BY c.orden, p.precio, p.nombre';
    return $pdo->query($sql)->fetchAll();
}
