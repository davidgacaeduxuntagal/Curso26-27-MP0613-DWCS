<?php
/*
 * bd.php — La conexión y las CONSULTAS (lecturas) de la base de datos
 *  Lo que cambia el estado de una reparación no está aquí: está en automata.php, dentro de una transacción.
 */
// TODO: incluir config.php

// TODO: conectar(): PDO -> la conexión se crea UNA sola vez; excepciones, fetch asociativo y preparadas reales; si falla, página de error

// TODO: contadores(): array -> [estado => cuántas reparaciones hay en él] (GROUP BY)

// TODO: reparaciones(int $estado): array -> el listado, de la más reciente a la más antigua; con $estado > 0, solo las de ese estado

// TODO: reparacion(int $id): ?array -> la reparación con el "total" de su presupuesto (NULL si aún no lo tiene), o null si no existe

// TODO: piezasDeReparacion(int $id): array -> las piezas del presupuesto: nombre, precio, cantidad y stock actual

// TODO: historial(int $id): array -> las transiciones de la reparación, de la primera a la última

// TODO: catalogo(): array -> todas las piezas [id => fila] con su stock y cuántas unidades "esperan" las reparaciones en ST4
