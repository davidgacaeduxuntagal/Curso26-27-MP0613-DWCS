<?php
/*
 * bd.php — Todo el acceso a la base de datos (PDO)
 *  El autómata no escribe SQL: sus acciones (AC) y varios de sus predicados (PL) llaman a estas funciones.
 *  Todas las sentencias con datos del usuario son consultas preparadas.
 */
// TODO: incluir config.php

// TODO: conectar(): PDO -> la conexión se crea UNA sola vez; excepciones, fetch asociativo y preparadas reales; si falla, página de error

// TODO: funcionesEnCartel(): array -> las funciones que aún no se han celebrado, con sus butacas libres (LEFT JOIN + GROUP BY)

// TODO: funcion(int $id): ?array -> una función con "libres" y "futura" (1 si no se ha celebrado), o null si no existe

// TODO: butacasOcupadas(int $funcion): array -> ["1-4", "1-5"...]: las butacas vendidas de una función

// TODO: vender(array $funcion, array $butacas, string $nombre, string $email): ?int -> TRANSACCIÓN: la compra y una entrada por butaca; null si alguna ya estaba vendida

// TODO: compra(int $id): ?array -> la compra con los datos de su función y sus butacas (["2-3", "2-4"]), o null

// TODO: anular(int $id): void -> borra la compra; sus entradas se borran solas (ON DELETE CASCADE)
