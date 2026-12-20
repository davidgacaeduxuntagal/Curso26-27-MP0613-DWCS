<?php
/*
 * automata.php — El autómata de UNA REPARACIÓN (DIAGRAMA ESTADO-TRANSICION/Automata-ServicioTecnico.pdf)
 *  El estado no viaja en un campo oculto: está en la columna "estado" de la tabla reparaciones. Cada transición
 *  es una TRANSACCIÓN: se bloquea la fila, se mira la tabla de eventos-estados, se evalúan los predicados, se
 *  ejecutan las acciones (SQL), se cambia el estado y se anota en el historial. Todo o nada.
 */
// TODO: incluir bd.php y funciones.php

// constantes del autómata: estados (ST) con sus nombres y eventos entrantes (EE) con los suyos
const ST0 = 0;      // todavía no existe
const ST1 = 1;      // Recibida
const ST2 = 2;      // Presupuestada (espera la respuesta del cliente)
const ST3 = 3;      // En reparación (las piezas ya se han retirado del almacén)
const ST4 = 4;      // Esperando piezas
const ST5 = 5;      // Reparada (lista para recoger)
const ST6 = 6;      // Entregada (final)
const ST7 = 7;      // Anulada (final)
const ESTADOS = [ST0 => '—', ST1 => 'Recibida', ST2 => 'Presupuestada', ST3 => 'En reparación', ST4 => 'Esperando piezas',
    ST5 => 'Reparada', ST6 => 'Entregada', ST7 => 'Anulada'];

const EE1 = 1;      // Alta
const EE2 = 2;      // Presupuestar
const EE3 = 3;      // Aceptar (el cliente acepta el presupuesto)
const EE4 = 4;      // HayPiezas: evento INTERNO (lo genera el programa cuando entra stock en el almacén)
const EE5 = 5;      // Terminar
const EE6 = 6;      // Entregar
const EE7 = 7;      // Anular
const EVENTOS = [EE1 => 'Alta', EE2 => 'Presupuestar', EE3 => 'Aceptar', EE4 => 'HayPiezas', EE5 => 'Terminar',
    EE6 => 'Entregar', EE7 => 'Anular'];

// TODO: tabla de eventos-estados: AUTOMATA[estado][evento] = número de transición (null es ---)

// TODO: alta(array $datos): int -> T1 (ST0 + Alta), AC3 y AC11: TRANSACCIÓN con la reparación y la primera fila de su historial; devuelve el id

// TODO: anotar(PDO $pdo, int $id, int $de, int $a, int $evento, string $nota): void -> AC11: una fila del historial (dentro de la transacción de quien la llama)

// TODO: transitar(int $id, int $evento, array $datos, ?int $version): array -> atiende un evento de una reparación en una TRANSACCIÓN; devuelve ['ok', 'aviso', 'errores']
        // TODO: ¿hay que avisar a las reparaciones que esperan piezas? (lo decide T7)
                // TODO: T2: ST1 o ST2 + Presupuestar. Antes: AC4 (leer el presupuesto). PL2 válido -> AC5 guardarlo
                // TODO: T3: ST2 + Aceptar. PL3 hay stock de todas las piezas -> AC6 retirarlas (ST3); si no, a esperar (ST4)
                // TODO: T4: ST4 + HayPiezas (evento interno): la misma pregunta y las mismas acciones que T3
                        // TODO: PL6: estaba en reparación (ST3) -> AC9: sus piezas vuelven al almacén
    // TODO: AC12 (evento interno): si han vuelto piezas al almacén, puede que alguna reparación que esperaba ya pueda empezar

// TODO: guardarPresupuesto(PDO $pdo, int $id, array $presupuesto): void -> AC5: diagnóstico y mano de obra (UPDATE) y las piezas (se borran las de antes y se insertan las nuevas)

// TODO: piezasQueFaltan(PDO $pdo, int $id): array -> PL3: los nombres de las piezas sin stock suficiente ([] si hay de todas); bloquea las filas de esas piezas

// TODO: moverStock(PDO $pdo, int $id, int $signo): void -> AC6 / AC9: retira (-1) o devuelve (+1) las piezas de la reparación con UN solo UPDATE con JOIN

// TODO: avisarEsperando(): int -> AC12: genera el evento interno HayPiezas para cada reparación en ST4, de la más antigua a la más reciente; devuelve cuántas pasan a ST3

// TODO: reponer(int $pieza, int $cantidad): bool -> entrada de stock en el almacén (false si la pieza no existe)
