<?php
/*
 * automata.php — El autómata de UNA PARTIDA (DIAGRAMA ESTADO-TRANSICION/Automata-DueloEnRed.pdf)
 *  El estado está en la fila de la partida, en la base de datos, y los eventos llegan de DOS navegadores. Cada
 *  evento se atiende en una TRANSACCIÓN que bloquea esa fila: si los dos jugadores pulsan a la vez, uno espera
 *  al otro. La ronda completa (ST3) es un estado transitorio: su evento interno se atiende en la misma petición.
 */
// TODO: incluir bd.php y funciones.php

// TODO: constantes del autómata: estados (ST) y eventos entrantes (EE)

// TODO: tabla de eventos-estados: AUTOMATA[estado][evento] = número de transición (null es ---)

// TODO: crear(string $nombre): int -> T1 (ST0 + Crear), AC3: inserta la partida en ST1 con su jugador A; devuelve el id

// TODO: transitar(int $id, int $evento, string $quien, array $datos): array -> atiende un evento de una partida en una TRANSACCIÓN; devuelve ['ok', 'aviso']
                // TODO: T3: ST2 + Jugar. Antes: AC5 (leer la jugada). PL0 es un jugador, PL3 jugada válida, PL4 aún no había jugado; AC6 guardarla; PL5 el rival ya había jugado
                // TODO: T4: ST3 + Interno. Antes: AC7 resolver la ronda (anotarla, dar el punto y borrar las jugadas); PL6 alguien llega a PUNTOS_PARA_GANAR: AC9 fin; si no, AC8 otra ronda
                // TODO: T5: ST1 o ST2 + Abandonar. PL0 es un jugador; PL7 ya había rival (ST2): AC10 gana el otro

// TODO: guardarPartida(PDO $pdo, array $partida): void -> AC11: el estado y todas las variables de estado, con un UPDATE
