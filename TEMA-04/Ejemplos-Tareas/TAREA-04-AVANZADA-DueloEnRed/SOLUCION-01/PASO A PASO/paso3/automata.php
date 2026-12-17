<?php
/*
 * automata.php — El autómata de UNA PARTIDA (DIAGRAMA ESTADO-TRANSICION/Automata-DueloEnRed.pdf)
 *  El estado está en la fila de la partida, en la base de datos, y los eventos llegan de DOS navegadores. Cada
 *  evento se atiende en una TRANSACCIÓN que bloquea esa fila: si los dos jugadores pulsan a la vez, uno espera
 *  al otro. La ronda completa (ST3) es un estado transitorio: su evento interno se atiende en la misma petición.
 */
// incluir bd.php y funciones.php
require_once __DIR__ . '/bd.php';
require_once __DIR__ . '/funciones.php';

// constantes del autómata: estados (ST) y eventos entrantes (EE)
const ST0 = 0;      // todavía no existe
const ST1 = 1;      // Esperando rival
const ST2 = 2;      // Ronda abierta (falta la jugada de uno o de los dos)
const ST3 = 3;      // Ronda completa: TRANSITORIO (nunca se guarda en la base de datos)
const ST4 = 4;      // Terminada
const ST5 = 5;      // Abandonada

const EE1 = 1;      // Crear
const EE2 = 2;      // Unirse
const EE3 = 3;      // Jugar
const EE4 = 4;      // Interno: los dos han jugado (lo genera el programa)
const EE5 = 5;      // Abandonar

// TODO: tabla de eventos-estados: AUTOMATA[estado][evento] = número de transición (null es ---)

// crear(string $nombre): int -> T1 (ST0 + Crear), AC3: inserta la partida en ST1 con su jugador A; devuelve el id
function crear(string $nombre): int
{
    $pdo = conectar();
    $consulta = $pdo->prepare('INSERT INTO partidas (jugador_a) VALUES (:nombre)');     // estado = 1 por defecto
    $consulta->execute(['nombre' => $nombre]);
    return (int) $pdo->lastInsertId();
}

// TODO: transitar(int $id, int $evento, string $quien, array $datos): array -> atiende un evento de una partida en una TRANSACCIÓN; devuelve ['ok', 'aviso']
                // TODO: T3: ST2 + Jugar. Antes: AC5 (leer la jugada). PL0 es un jugador, PL3 jugada válida, PL4 aún no había jugado; AC6 guardarla; PL5 el rival ya había jugado
                // TODO: T4: ST3 + Interno. Antes: AC7 resolver la ronda (anotarla, dar el punto y borrar las jugadas); PL6 alguien llega a PUNTOS_PARA_GANAR: AC9 fin; si no, AC8 otra ronda
                // TODO: T5: ST1 o ST2 + Abandonar. PL0 es un jugador; PL7 ya había rival (ST2): AC10 gana el otro

// TODO: guardarPartida(PDO $pdo, array $partida): void -> AC11: el estado y todas las variables de estado, con un UPDATE
