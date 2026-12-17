<?php
/*
 * automata.php — El autómata de UNA REPARACIÓN (DIAGRAMA ESTADO-TRANSICION/Automata-ServicioTecnico.pdf)
 *  El estado no viaja en un campo oculto: está en la columna "estado" de la tabla reparaciones. Cada transición
 *  es una TRANSACCIÓN: se bloquea la fila, se mira la tabla de eventos-estados, se evalúan los predicados, se
 *  ejecutan las acciones (SQL), se cambia el estado y se anota en el historial. Todo o nada.
 */
// incluir bd.php y funciones.php
require_once __DIR__ . '/bd.php';
require_once __DIR__ . '/funciones.php';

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

// tabla de eventos-estados: AUTOMATA[estado][evento] = número de transición (null es ---)
const AUTOMATA = [
    //       Alta         Presupuestar Aceptar      HayPiezas    Terminar     Entregar     Anular
    ST0 => [EE1 => 1,    EE2 => null, EE3 => null, EE4 => null, EE5 => null, EE6 => null, EE7 => null],
    ST1 => [EE1 => null, EE2 => 2,    EE3 => null, EE4 => null, EE5 => null, EE6 => null, EE7 => 7],
    ST2 => [EE1 => null, EE2 => 2,    EE3 => 3,    EE4 => null, EE5 => null, EE6 => null, EE7 => 7],
    ST3 => [EE1 => null, EE2 => null, EE3 => null, EE4 => null, EE5 => 5,    EE6 => null, EE7 => 7],
    ST4 => [EE1 => null, EE2 => null, EE3 => null, EE4 => 4,    EE5 => null, EE6 => null, EE7 => 7],
    ST5 => [EE1 => null, EE2 => null, EE3 => null, EE4 => null, EE5 => null, EE6 => 6,    EE7 => null],
    ST6 => [EE1 => null, EE2 => null, EE3 => null, EE4 => null, EE5 => null, EE6 => null, EE7 => null],
    ST7 => [EE1 => null, EE2 => null, EE3 => null, EE4 => null, EE5 => null, EE6 => null, EE7 => null],
];

// alta(array $datos): int -> T1 (ST0 + Alta), AC3 y AC11: TRANSACCIÓN con la reparación y la primera fila de su historial; devuelve el id
function alta(array $datos): int
{
    $pdo = conectar();
    $pdo->beginTransaction();
    try {
        $consulta = $pdo->prepare('INSERT INTO reparaciones (cliente, telefono, equipo, averia) VALUES (:cliente, :telefono, :equipo, :averia)');
        $consulta->execute($datos);                           // las claves de $datos son los parámetros de la consulta
        $id = (int) $pdo->lastInsertId();
        anotar($pdo, $id, ST0, ST1, EE1, '');
        $pdo->commit();
        return $id;
    } catch (Throwable $e) {
        $pdo->rollBack();                                     // si falla el historial, tampoco queda la reparación
        throw $e;
    }
}

// anotar(PDO $pdo, int $id, int $de, int $a, int $evento, string $nota): void -> AC11: una fila del historial (dentro de la transacción de quien la llama)
function anotar(PDO $pdo, int $id, int $de, int $a, int $evento, string $nota): void
{
    $consulta = $pdo->prepare('INSERT INTO historial (reparacion, de, a, evento, nota) VALUES (:id, :de, :a, :evento, :nota)');
    $consulta->execute(['id' => $id, 'de' => $de, 'a' => $a, 'evento' => EVENTOS[$evento], 'nota' => mb_substr($nota, 0, 255)]);
}

// transitar(int $id, int $evento, array $datos, ?int $version): array -> atiende un evento de una reparación en una TRANSACCIÓN; devuelve ['ok', 'aviso', 'errores']
function transitar(int $id, int $evento, array $datos = [], ?int $version = null): array
{
    $pdo = conectar();
    $pdo->beginTransaction();
    try {
        // AC1: leer la reparación BLOQUEANDO su fila (FOR UPDATE): si otra petición está cambiando esta misma
        // reparación, esta espera aquí a que termine y ve ya su resultado
        $consulta = $pdo->prepare('SELECT estado, version FROM reparaciones WHERE id = :id FOR UPDATE');
        $consulta->execute(['id' => $id]);
        $fila = $consulta->fetch();
        $estado = $fila === false ? ST0 : (int) $fila['estado'];
        $transicion = AUTOMATA[$estado][$evento] ?? null;
        // PL0: la página estaba al día (su versión es la de la base de datos). Los eventos internos no traen versión
        $pl0 = $version === null || ($fila !== false && $version === (int) $fila['version']);
        $nuevo = $estado;
        $nota = '';
        $aviso = '';
        $errores = [];
        // ¿hay que avisar a las reparaciones que esperan piezas? (lo decide T7)
        $devueltas = false;
        if (!$pl0) {
            $aviso = 'La reparación ha cambiado desde que abriste la página: revisa cómo está ahora.';
        } else {
            switch ($transicion) {
                // T2: ST1 o ST2 + Presupuestar. Antes: AC4 (leer el presupuesto). PL2 válido -> AC5 guardarlo
                case 2:
                    [$presupuesto, $errores] = leerPresupuesto($datos, catalogo());
                    $pl2 = $errores === [];
                    if ($pl2) {
                        guardarPresupuesto($pdo, $id, $presupuesto);
                        $nuevo = ST2;
                        $nota = 'Presupuesto: ' . euros(reparacion($id)['total']);
                        $aviso = 'Presupuesto guardado: ' . euros(reparacion($id)['total']) . '.';
                    }
                    break;

                // T3: ST2 + Aceptar. PL3 hay stock de todas las piezas -> AC6 retirarlas (ST3); si no, a esperar (ST4)
                case 3:
                // T4: ST4 + HayPiezas (evento interno): la misma pregunta y las mismas acciones que T3
                case 4:
                    $faltan = piezasQueFaltan($pdo, $id);
                    $pl3 = $faltan === [];
                    if ($pl3) {
                        moverStock($pdo, $id, -1);
                        $nuevo = ST3;
                        $nota = 'Piezas retiradas del almacén';
                        $aviso = 'La reparación está en marcha: las piezas se han retirado del almacén.';
                    } else {
                        $nuevo = ST4;
                        $nota = 'Faltan: ' . implode(', ', $faltan);
                        $aviso = 'Presupuesto aceptado, pero faltan piezas (' . implode(', ', $faltan) . '): la reparación espera.';
                    }
                    break;

                // T5: ST3 + Terminar
                case 5:
                    $nuevo = ST5;
                    $aviso = 'Reparación terminada: se puede avisar al cliente.';
                    break;

                // T6: ST5 + Entregar. Antes: AC7 (leer lo cobrado). PL4 coincide con el total del presupuesto
                case 6:
                    $total = number_format((float) reparacion($id)['total'], 2, '.', '');
                    $pl4 = leerImporte($datos['cobrado'] ?? null) === $total;
                    if ($pl4) {
                        $nuevo = ST6;
                        $nota = 'Cobrado: ' . euros($total);
                        $aviso = 'Equipo entregado y cobrado.';
                    } else {
                        $errores['cobrado'] = 'El importe cobrado debe ser ' . euros($total) . '.';
                    }
                    break;

                // T7: ST1, ST2, ST3 o ST4 + Anular. Antes: AC8 (leer el motivo). PL5 motivo válido
                case 7:
                    $motivo = entrada($datos, 'motivo');
                    $pl5 = mb_strlen($motivo) >= 5 && mb_strlen($motivo) <= 200;
                    if ($pl5) {
                        // PL6: estaba en reparación (ST3) -> AC9: sus piezas vuelven al almacén
                        $pl6 = $estado === ST3;
                        if ($pl6) {
                            moverStock($pdo, $id, +1);
                            $devueltas = true;
                        }
                        $nuevo = ST7;
                        $nota = 'Motivo: ' . $motivo;
                        $aviso = 'Reparación anulada.';
                    } else {
                        $errores['motivo'] = 'Escribe el motivo de la anulación (de 5 a 200 caracteres).';
                    }
                    break;

                // --- : ese evento no se espera en ese estado (o la reparación no existe)
                default:
                    $aviso = 'Una reparación «' . ESTADOS[$estado] . '» no admite la operación «' . (EVENTOS[$evento] ?? '?') . '».';
            }
        }
        // ¿ha habido transición? Sin ella (PL0, ---, errores o T4 que sigue esperando) no se toca nada
        $hecho = $pl0 && $transicion !== null && $errores === [] && !($transicion === 4 && $nuevo === ST4);
        if ($hecho) {
            // AC10: el nuevo estado y una versión más; AC11: el historial
            $consulta = $pdo->prepare('UPDATE reparaciones SET estado = :estado, version = version + 1 WHERE id = :id');
            $consulta->execute(['estado' => $nuevo, 'id' => $id]);
            anotar($pdo, $id, $estado, $nuevo, $evento, $nota);
            $pdo->commit();
        } else {
            $pdo->rollBack();
        }
    } catch (Throwable $e) {
        $pdo->rollBack();                                     // un error a medias no deja nada cambiado
        throw $e;
    }
    // AC12 (evento interno): si han vuelto piezas al almacén, puede que alguna reparación que esperaba ya pueda empezar
    if ($hecho && $devueltas) {
        $pasan = avisarEsperando();
        if ($pasan > 0) {
            $aviso .= ' Con las piezas devueltas, ' . ($pasan === 1 ? 'una reparación que esperaba ha pasado' : "$pasan reparaciones que esperaban han pasado")
                . ' a «' . ESTADOS[ST3] . '».';
        }
    }
    return ['ok' => $hecho, 'aviso' => $aviso, 'errores' => $errores];
}

// guardarPresupuesto(PDO $pdo, int $id, array $presupuesto): void -> AC5: diagnóstico y mano de obra (UPDATE) y las piezas (se borran las de antes y se insertan las nuevas)
function guardarPresupuesto(PDO $pdo, int $id, array $presupuesto): void
{
    $consulta = $pdo->prepare('UPDATE reparaciones SET diagnostico = :diagnostico, mano_obra = :mano_obra WHERE id = :id');
    $consulta->execute(['diagnostico' => $presupuesto['diagnostico'], 'mano_obra' => $presupuesto['mano_obra'], 'id' => $id]);
    $consulta = $pdo->prepare('DELETE FROM reparacion_piezas WHERE reparacion = :id');
    $consulta->execute(['id' => $id]);
    $consulta = $pdo->prepare('INSERT INTO reparacion_piezas (reparacion, pieza, cantidad) VALUES (:id, :pieza, :cantidad)');
    foreach ($presupuesto['piezas'] as $pieza => $cantidad) {
        $consulta->execute(['id' => $id, 'pieza' => $pieza, 'cantidad' => $cantidad]);
    }
}

// piezasQueFaltan(PDO $pdo, int $id): array -> PL3: los nombres de las piezas sin stock suficiente ([] si hay de todas); bloquea las filas de esas piezas
function piezasQueFaltan(PDO $pdo, int $id): array
{
    // FOR UPDATE también aquí: entre esta pregunta y el UPDATE del stock, nadie más puede llevarse estas piezas
    $consulta = $pdo->prepare(
        'SELECT p.nombre, p.stock, rp.cantidad
         FROM reparacion_piezas rp JOIN piezas p ON p.id = rp.pieza
         WHERE rp.reparacion = :id ORDER BY p.nombre FOR UPDATE');
    $consulta->execute(['id' => $id]);
    $faltan = [];
    foreach ($consulta as $pieza) {
        if ($pieza['stock'] < $pieza['cantidad']) {
            $faltan[] = $pieza['nombre'];
        }
    }
    return $faltan;
}

// moverStock(PDO $pdo, int $id, int $signo): void -> AC6 / AC9: retira (-1) o devuelve (+1) las piezas de la reparación con UN solo UPDATE con JOIN
function moverStock(PDO $pdo, int $id, int $signo): void
{
    $consulta = $pdo->prepare(
        'UPDATE piezas p JOIN reparacion_piezas rp ON rp.pieza = p.id
         SET p.stock = p.stock + :signo * rp.cantidad
         WHERE rp.reparacion = :id');
    $consulta->execute(['signo' => $signo, 'id' => $id]);
}

// avisarEsperando(): int -> AC12: genera el evento interno HayPiezas para cada reparación en ST4, de la más antigua a la más reciente; devuelve cuántas pasan a ST3
function avisarEsperando(): int
{
    $pasan = 0;
    $esperando = conectar()->query('SELECT id FROM reparaciones WHERE estado = ' . ST4 . ' ORDER BY id')->fetchAll(PDO::FETCH_COLUMN);
    foreach ($esperando as $id) {
        // cada una en su propia transacción: la primera que puede se lleva las piezas, y la siguiente ya ve el stock que queda
        if (transitar((int) $id, EE4)['ok']) {
            $pasan++;
        }
    }
    return $pasan;
}

// reponer(int $pieza, int $cantidad): bool -> entrada de stock en el almacén (false si la pieza no existe)
function reponer(int $pieza, int $cantidad): bool
{
    $consulta = conectar()->prepare('UPDATE piezas SET stock = stock + :cantidad WHERE id = :id');
    $consulta->execute(['cantidad' => $cantidad, 'id' => $pieza]);
    return $consulta->rowCount() === 1;                       // 0 filas cambiadas: no hay ninguna pieza con ese id
}
