<?php
/*
 * consultas.php — Las consultas de la carta (solo lectura)
 *  Reciben la conexión y devuelven arrays: no escriben HTML. Si algo falla, la PDOException sube hasta index.php.
 */

// TODO: categorias(PDO $pdo): array -> [id => nombre] de todas las categorías en el orden de la carta (para el select y para validar)

// TODO: buscarPlatos(PDO $pdo, ?int $categoria, bool $soloVegetarianos, ?float $precioMax): array -> platos disponibles con los filtros (null o false = sin ese filtro), en el orden de la carta
