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

// tabla de eventos-estados: AUTOMATA[estado][evento] = número de transición (null es ---)
const AUTOMATA = [
    //       Crear        Unirse       Jugar        Interno      Abandonar
    ST0 => [EE1 => 1,    EE2 => null, EE3 => null, EE4 => null, EE5 => null],
    ST1 => [EE1 => null, EE2 => 2,    EE3 => null, EE4 => null, EE5 => 5],
    ST2 => [EE1 => null, EE2 => null, EE3 => 3,    EE4 => null, EE5 => 5],
    ST3 => [EE1 => null, EE2 => null, EE3 => null, EE4 => 4,    EE5 => null],
    ST4 => [EE1 => null, EE2 => null, EE3 => null, EE4 => null, EE5 => null],
    ST5 => [EE1 => null, EE2 => null, EE3 => null, EE4 => null, EE5 => null],
];

// crear(string $nombre): int -> T1 (ST0 + Crear), AC3: inserta la partida en ST1 con su jugador A; devuelve el id
function crear(string $nombre): int
{
    $pdo = conectar();
    $consulta = $pdo->prepare('INSERT INTO partidas (jugador_a) VALUES (:nombre)');     // estado = 1 por defecto
    $consulta->execute(['nombre' => $nombre]);
    return (int) $pdo->lastInsertId();
}

// transitar(int $id, int $evento, string $quien, array $datos): array -> atiende un evento de una partida en una TRANSACCIÓN; devuelve ['ok', 'aviso']
function transitar(int $id, int $evento, string $quien, array $datos = []): array
{
    $pdo = conectar();
    $pdo->beginTransaction();
    try {
        // AC1: leer la partida BLOQUEANDO su fila (FOR UPDATE): si el rival pulsa a la vez, su petición espera
        // aquí a que esta termine y ve ya la jugada que esta ha guardado
        $consulta = $pdo->prepare('SELECT * FROM partidas WHERE id = :id FOR UPDATE');
        $consulta->execute(['id' => $id]);
        $partida = $consulta->fetch();
        $estado = $partida === false ? ST0 : (int) $partida['estado'];
        $transicion = AUTOMATA[$estado][$evento] ?? null;
        $pl0 = $quien === 'A' || $quien === 'B';              // PL0: quien manda el evento es uno de los dos jugadores
        $hecho = false;
        $aviso = '';
        do {
            switch ($transicion) {
                // T2: ST1 + Unirse. Antes: AC2 (leer el nombre). PL1 nombre válido, PL2 distinto del de su rival; AC4 entra el rival
                case 2:
                    $nombre = leerNombre($datos);
                    $pl1 = $nombre !== null;
                    $pl2 = $pl1 && mb_strtolower($nombre) !== mb_strtolower($partida['jugador_a']);
                    if (!$pl1) {
                        $aviso = MENSAJE_NOMBRE;
                    } elseif (!$pl2) {
                        $aviso = 'Elige un nombre distinto del de tu rival.';
                    } else {
                        $partida['jugador_b'] = $nombre;
                        $partida['ronda'] = 1;
                        $estado = ST2;
                        $hecho = true;
                    }
                    break;

                // T3: ST2 + Jugar. Antes: AC5 (leer la jugada). PL0 es un jugador, PL3 jugada válida, PL4 aún no había jugado; AC6 guardarla; PL5 el rival ya había jugado
                case 3:
                    $jugada = entrada($datos, 'jugar');
                    $mia = 'jugada_' . strtolower($quien);              // jugada_a o jugada_b
                    $suya = $quien === 'A' ? 'jugada_b' : 'jugada_a';
                    $pl3 = isset(JUGADAS[$jugada]);
                    $pl4 = $pl0 && $partida[$mia] === null;
                    if (!$pl0) {
                        $aviso = 'Solo los dos jugadores pueden jugar.';
                    } elseif (!$pl3) {
                        $aviso = 'Elige piedra, papel o tijera.';
                    } elseif (!$pl4) {
                        $aviso = 'Ya has jugado esta ronda: espera a tu rival.';
                    } else {
                        $partida[$mia] = $jugada;
                        $hecho = true;
                        $pl5 = $partida[$suya] !== null;
                        $estado = $pl5 ? ST3 : ST2;                     // con las dos jugadas, la ronda está completa
                    }
                    break;

                // T4: ST3 + Interno. Antes: AC7 resolver la ronda (anotarla, dar el punto y borrar las jugadas); PL6 alguien llega a PUNTOS_PARA_GANAR: AC9 fin; si no, AC8 otra ronda
                case 4:
                    $gana = ganadorRonda($partida['jugada_a'], $partida['jugada_b']);
                    $consulta = $pdo->prepare('INSERT INTO rondas (partida, numero, jugada_a, jugada_b, ganador) VALUES (:partida, :numero, :a, :b, :ganador)');
                    $consulta->execute(['partida' => $id, 'numero' => $partida['ronda'], 'a' => $partida['jugada_a'],
                        'b' => $partida['jugada_b'], 'ganador' => $gana]);
                    $partida['jugada_a'] = null;
                    $partida['jugada_b'] = null;
                    if ($gana !== null) {
                        $partida['puntos_' . strtolower($gana)]++;
                    }
                    $pl6 = $gana !== null && $partida['puntos_' . strtolower($gana)] >= PUNTOS_PARA_GANAR;
                    if ($pl6) {
                        $partida['ganador'] = $gana;
                        $estado = ST4;
                    } else {
                        $partida['ronda']++;
                        $estado = ST2;
                    }
                    break;

                // T5: ST1 o ST2 + Abandonar. PL0 es un jugador; PL7 ya había rival (ST2): AC10 gana el otro
                case 5:
                    if (!$pl0) {
                        $aviso = 'Solo los dos jugadores pueden abandonar la partida.';
                    } else {
                        $pl7 = $estado === ST2;
                        if ($pl7) {
                            $partida['ganador'] = $quien === 'A' ? 'B' : 'A';
                        }
                        $estado = ST5;
                        $hecho = true;
                    }
                    break;

                // --- : ese evento no se espera en ese estado (o la partida no existe)
                default:
                    $aviso = 'Eso no se puede hacer ahora en esta partida.';
            }
            // evento interno: si la partida ha quedado en ST3, la tabla dice qué transición lo atiende, y se hace ya
            $transicion = $estado === ST3 ? AUTOMATA[ST3][EE4] : null;
        } while ($transicion !== null);
        if ($hecho) {
            $partida['estado'] = $estado;                     // nunca ST3: el bucle no termina en él
            guardarPartida($pdo, $partida);
            $pdo->commit();
        } else {
            $pdo->rollBack();
        }
    } catch (Throwable $e) {
        $pdo->rollBack();                                     // un error a medias no deja nada cambiado
        throw $e;
    }
    return ['ok' => $hecho, 'aviso' => $aviso];
}

// guardarPartida(PDO $pdo, array $partida): void -> AC11: el estado y todas las variables de estado, con un UPDATE
function guardarPartida(PDO $pdo, array $partida): void
{
    $consulta = $pdo->prepare(
        'UPDATE partidas SET jugador_b = :jugador_b, estado = :estado, ronda = :ronda, jugada_a = :jugada_a, jugada_b = :jugada_b,
                puntos_a = :puntos_a, puntos_b = :puntos_b, ganador = :ganador
         WHERE id = :id');
    // de la fila solo se mandan las columnas que tienen parámetro en la consulta (sobran jugador_a y creada)
    $consulta->execute(array_diff_key($partida, ['jugador_a' => 0, 'creada' => 0]));
}
