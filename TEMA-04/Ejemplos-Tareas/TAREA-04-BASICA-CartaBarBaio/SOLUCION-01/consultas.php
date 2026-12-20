<?php
/*
 * consultas.php — Las consultas de la carta (solo lectura)
 *  Reciben la conexión y devuelven arrays: no escriben HTML. Si algo falla, la PDOException sube hasta index.php.
 */
declare(strict_types=1);

// categorias(PDO $pdo): array -> [id => nombre] de todas las categorías en el orden de la carta (para el select y para validar)
function categorias(PDO $pdo): array
{
    // no lleva ningún dato del usuario: basta con query().
    // FETCH_KEY_PAIR: la 1.ª columna es la clave del array y la 2.ª el valor -> [2 => 'Entrantes', 4 => 'Raciones'...]
    return $pdo->query('SELECT id, nombre FROM categorias ORDER BY orden')->fetchAll(PDO::FETCH_KEY_PAIR);
}

// buscarPlatos(PDO $pdo, ?int $categoria, bool $soloVegetarianos, ?float $precioMax): array -> platos disponibles con los filtros (null o false = sin ese filtro), en el orden de la carta
function buscarPlatos(PDO $pdo, ?int $categoria, bool $soloVegetarianos, ?float $precioMax): array
{
    // el WHERE se construye con un array de condiciones: cada filtro añade su condición con un MARCADOR (:nombre)
    // y su valor en $parametros. Los valores nunca se concatenan en el SQL.
    $condiciones = ['p.disponible = 1'];                 // siempre: solo lo que se puede pedir hoy
    $parametros = [];
    if ($categoria !== null) {
        $condiciones[] = 'p.categoria = :categoria';
        $parametros['categoria'] = $categoria;
    }
    if ($soloVegetarianos) {
        $condiciones[] = 'p.vegetariano = 1';            // valor fijo escrito por nosotros: no necesita marcador
    }
    if ($precioMax !== null) {
        $condiciones[] = 'p.precio <= :precio_max';
        $parametros['precio_max'] = $precioMax;
    }

    $sql = 'SELECT p.nombre, p.descripcion, p.precio, p.vegetariano, c.nombre AS categoria
            FROM platos p JOIN categorias c ON c.id = p.categoria
            WHERE ' . implode(' AND ', $condiciones) . '
            ORDER BY c.orden, p.precio, p.nombre';
    $consulta = $pdo->prepare($sql);
    $consulta->execute($parametros);                      // ['categoria' => 1, 'precio_max' => 9.5]
    return $consulta->fetchAll();
}
