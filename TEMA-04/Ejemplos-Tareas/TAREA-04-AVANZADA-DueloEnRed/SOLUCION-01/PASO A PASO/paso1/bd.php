<?php
/*
 * bd.php — La conexión y las CONSULTAS (lecturas) de la base de datos
 *  Lo que cambia el estado de una partida no está aquí: está en automata.php, dentro de una transacción.
 */
// TODO: incluir config.php

// TODO: conectar(): PDO -> la conexión se crea UNA sola vez; excepciones, fetch asociativo y preparadas reales; si falla, página de error

// TODO: partidasEnEstado(int $estado): array -> las partidas que están en un estado (las que esperan rival, las que se están jugando), de la más antigua a la más reciente

// TODO: partida(int $id): ?array -> la fila de la partida (estado y variables de estado), o null si no existe

// TODO: rondas(int $id): array -> las rondas ya resueltas de una partida, en orden

// TODO: clasificacion(): array -> los 10 mejores: jugador, partidas con ganador que ha jugado y cuántas ha ganado (UNION ALL + GROUP BY)
