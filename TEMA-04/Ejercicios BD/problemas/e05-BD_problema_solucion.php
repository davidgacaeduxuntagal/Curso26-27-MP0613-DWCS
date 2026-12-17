<?php
/*
 * e05-BD_problema_solucion.php
 *  (FICHERO CON LAS SOLUCIONES)
 *  Problemas de: transacciones (todo o nada, ventas atómicas, FOR UPDATE, commit implícito, reintentos)
 *  (repasa los ejemplos de ../e05-BD.php)
 *
 *  Resuelve cada problema donde se indica y ejecútalo en modo depuración para comprobarlo.
 *  Necesita la base de datos "proyecto" y MariaDB arrancado. Al final se devuelven las unidades a sus
 *  valores originales.
 */
require_once __DIR__ . '/../utilidades.php';

$pdo = conexionEjemplos();

/** Unidades de un producto en una tienda (0 si no hay fila). */
function unidades(PDO $pdo, int $producto, int $tienda): int
{
    $consulta = $pdo->prepare('SELECT unidades FROM stocks WHERE producto = ? AND tienda = ?');
    $consulta->execute([$producto, $tienda]);
    return (int) $consulta->fetchColumn();
}

// =============================================================================================
// PROBLEMA 1. Ajustar varios stocks: todos o ninguno
//  Tras el inventario hay que fijar las unidades de varias filas de stock. Un compañero lo ha escrito así
//  (con el fallo de !exec de los apuntes y sin deshacer si salta una excepción):
//
//      $pdo->beginTransaction(); $ok = true;
//      foreach ($cambios as [$p, $t, $u]) { if (!$pdo->exec("UPDATE stocks SET unidades=$u WHERE ...")) $ok = false; }
//      $ok ? $pdo->commit() : $pdo->rollBack();
//
//  Escribe ajustarStocks(PDO $pdo, array $cambios): int (cada cambio es [producto, tienda, unidades]) con una
//  sentencia preparada y el patrón try/commit/rollBack: devuelve cuántas filas han cambiado y, si algo
//  falla, no cambia nada y relanza la excepción.
// =============================================================================================
titulo('Problema 1');
$inventario = [[1, 1, 3], [1, 2, 1], [15, 1, 4]];       // la segunda ya tiene 1: no cambia
$conError = [[1, 1, 5], [15, 1, -2]];                    // -2 no cabe en un INT UNSIGNED
// completa aquí tu solución
// ---- SOLUCIÓN ----
function ajustarStocks(PDO $pdo, array $cambios): int
{
    $fijar = $pdo->prepare('UPDATE stocks SET unidades = ? WHERE producto = ? AND tienda = ?');
    $pdo->beginTransaction();
    try {
        $cambiadas = 0;
        foreach ($cambios as [$producto, $tienda, $unidades]) {
            $fijar->execute([$unidades, $producto, $tienda]);
            $cambiadas += $fijar->rowCount();
        }
        $pdo->commit();
        return $cambiadas;
    } catch (Throwable $e) {
        $pdo->rollBack();
        throw $e;
    }
}

ver('inventario', ajustarStocks($pdo, $inventario));                       // 2
ver('ahora', [unidades($pdo, 1, 1), unidades($pdo, 1, 2), unidades($pdo, 15, 1)]); // [3, 1, 4]
try {
    ajustarStocks($pdo, $conError);
} catch (PDOException $e) {
    ver('con error', $e->errorInfo[1]);                                    // 1264
}
ver('no ha cambiado nada', [unidades($pdo, 1, 1), unidades($pdo, 15, 1)]); // [3, 4]

// =============================================================================================
// PROBLEMA 2. Vender sin vender lo que no hay
//  Escribe venderUnidad(PDO $pdo, int $producto, int $tienda): bool que reste UNA unidad solo si queda
//  alguna, con una sola sentencia (sin leer antes), y devuelva si se ha podido vender. Prueba a vender dos
//  veces la consola (producto 1) de SUCURSAL1 (tienda 2), que tiene 1.
// =============================================================================================
titulo('Problema 2');
// completa aquí tu solución
// ---- SOLUCIÓN ----
function venderUnidad(PDO $pdo, int $producto, int $tienda): bool
{
    $venta = $pdo->prepare('UPDATE stocks SET unidades = unidades - 1 WHERE producto = ? AND tienda = ? AND unidades >= 1');
    $venta->execute([$producto, $tienda]);
    return $venta->rowCount() === 1;
}

ver('primera venta', venderUnidad($pdo, 1, 2));                            // true
ver('segunda venta', venderUnidad($pdo, 1, 2));                            // false
ver('quedan', unidades($pdo, 1, 2));                                       // 0

// =============================================================================================
// PROBLEMA 3. Vaciar una tienda en otra
//  Escribe moverTodo(PDO $pdo, int $producto, int $origen, int $destino): int que lleve TODAS las unidades
//  del producto de la tienda de origen a la de destino y borre la fila de origen. Dentro de una
//  transacción: lee las unidades con FOR UPDATE (nadie puede venderlas mientras), borra la fila del origen
//  y suma en el destino (exista o no su fila). Devuelve las unidades movidas (0 si no había).
// =============================================================================================
titulo('Problema 3');
// completa aquí tu solución
// ---- SOLUCIÓN ----
function moverTodo(PDO $pdo, int $producto, int $origen, int $destino): int
{
    $pdo->beginTransaction();
    try {
        $leer = $pdo->prepare('SELECT unidades FROM stocks WHERE producto = ? AND tienda = ? FOR UPDATE');
        $leer->execute([$producto, $origen]);
        $unidades = (int) $leer->fetchColumn();
        if ($unidades > 0) {
            $pdo->prepare('DELETE FROM stocks WHERE producto = ? AND tienda = ?')->execute([$producto, $origen]);
            $pdo->prepare('INSERT INTO stocks (producto, tienda, unidades) VALUES (?, ?, ?) '
                . 'ON DUPLICATE KEY UPDATE unidades = unidades + VALUES(unidades)')->execute([$producto, $destino, $unidades]);
        }
        $pdo->commit();
        return $unidades;
    } catch (Throwable $e) {
        $pdo->rollBack();
        throw $e;
    }
}

ver('PAPYRE62GB (15) de CENTRAL a SUCURSAL2', moverTodo($pdo, 15, 1, 3));  // 4
ver('CENTRAL / SUCURSAL2', [unidades($pdo, 15, 1), unidades($pdo, 15, 3)]); // [0, 5]
ver('otra vez (ya no queda nada)', moverTodo($pdo, 15, 1, 3));             // 0

// =============================================================================================
// PROBLEMA 4. Un script de cambios que no se queda a medias
//  Escribe ejecutarScript(PDO $pdo, array $sentencias): int que ejecute todas las sentencias en una
//  transacción y devuelva el total de filas cambiadas. Como las sentencias de estructura (CREATE, ALTER,
//  DROP, TRUNCATE, RENAME) cerrarían la transacción, si hay alguna (salvo CREATE TEMPORARY) lanza
//  InvalidArgumentException ANTES de ejecutar nada. Si una falla, se deshace todo y se relanza.
// =============================================================================================
titulo('Problema 4');
$bueno = ["INSERT INTO familias VALUES ('ZZ1', 'Prueba 1'), ('ZZ2', 'Prueba 2')", "DELETE FROM familias WHERE cod LIKE 'ZZ_'"];
$conDdl = ["INSERT INTO familias VALUES ('ZZ1', 'Prueba 1')", 'create table zz_copia (id int)'];
$conFallo = ["INSERT INTO familias VALUES ('ZZ1', 'Prueba 1')", "INSERT INTO familias VALUES ('CONSOL', 'Repetida')"];
// completa aquí tu solución
// ---- SOLUCIÓN ----
function ejecutarScript(PDO $pdo, array $sentencias): int
{
    foreach ($sentencias as $sql) {
        if (preg_match('/^\s*(CREATE(?!\s+TEMPORARY)|ALTER|DROP|TRUNCATE|RENAME)\b/i', $sql)) {
            throw new InvalidArgumentException("Sentencia de estructura no permitida: $sql");
        }
    }
    $pdo->beginTransaction();
    try {
        $filas = 0;
        foreach ($sentencias as $sql) {
            $filas += $pdo->exec($sql);
        }
        $pdo->commit();
        return $filas;
    } catch (Throwable $e) {
        $pdo->rollBack();
        throw $e;
    }
}

ver('script bueno', ejecutarScript($pdo, $bueno));                         // 4
verError('script con CREATE TABLE', fn() => ejecutarScript($pdo, $conDdl)); // "InvalidArgumentException: Sentencia de estructura no permitida: create table zz_copia (id int)"
verError('script con un fallo', fn() => ejecutarScript($pdo, $conFallo));  // "PDOException: SQLSTATE[23000]: Integrity constraint violation: 1062 Duplicate entry 'CONSOL' for key 'PRIMARY'"
ver('ZZ1 no se ha quedado', $pdo->query("SELECT COUNT(*) FROM familias WHERE cod = 'ZZ1'")->fetchColumn()); // 0

// =============================================================================================
// PROBLEMA 5. Reintentar si hay un bloqueo
//  Cuando dos transacciones se bloquean, MariaDB cancela una con el error 1213 (deadlock) o 1205 (tiempo
//  de espera agotado) y lo correcto es REPETIRLA. Escribe conReintentos(callable $trabajo, int $maximo):
//  mixed que ejecute $trabajo y, si lanza una PDOException con esos códigos, lo vuelva a intentar hasta
//  $maximo veces en total; cualquier otra excepción se relanza sin reintentar. Se prueba con trabajos
//  simulados que fallan las primeras veces.
// =============================================================================================
titulo('Problema 5');
function bloqueoSimulado(int $codigo): PDOException
{
    $e = new PDOException("Error $codigo simulado");
    $e->errorInfo = ['40001', $codigo, 'simulado'];
    return $e;
}

$intentos = 0;
$fallaDosVeces = function () use (&$intentos) {
    $intentos++;
    if ($intentos <= 2) {
        throw bloqueoSimulado(1213);
    }
    return "hecho en el intento $intentos";
};
// completa aquí tu solución
// ---- SOLUCIÓN ----
function conReintentos(callable $trabajo, int $maximo): mixed
{
    for ($intento = 1; ; $intento++) {
        try {
            return $trabajo();
        } catch (PDOException $e) {
            $reintentable = in_array($e->errorInfo[1] ?? null, [1205, 1213], true);
            if (!$reintentable || $intento >= $maximo) {
                throw $e;
            }
        }
    }
}

ver('falla 2 veces, máximo 3', conReintentos($fallaDosVeces, 3));          // "hecho en el intento 3"
$intentos = 0;
verError('falla 2 veces, máximo 2', fn() => conReintentos($fallaDosVeces, 2)); // "PDOException: Error 1213 simulado"
$otroError = function () use (&$intentos) {
    $intentos++;
    throw bloqueoSimulado(1062);
};
$intentos = 0;
verError('otro error', fn() => conReintentos($otroError, 5));              // "PDOException: Error 1062 simulado"
ver('intentos con otro error', $intentos);                                 // 1

// ----- Dejarlo como estaba ---------------------------------------------------------------------
$pdo->exec('UPDATE stocks SET unidades = 2 WHERE producto = 1 AND tienda = 1');
$pdo->exec('UPDATE stocks SET unidades = 1 WHERE producto = 1 AND tienda = 2');
$pdo->exec('DELETE FROM stocks WHERE producto = 15');
$pdo->exec('INSERT INTO stocks (producto, tienda, unidades) VALUES (15, 1, 2), (15, 3, 1)');
$pdo->exec("DELETE FROM familias WHERE cod LIKE 'ZZ_'");
ver('restaurado', [unidades($pdo, 1, 1), unidades($pdo, 1, 2), unidades($pdo, 15, 1), unidades($pdo, 15, 3)]); // [2, 1, 2, 1]
