<?php
/*
 * e05-BD_problema.php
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

// =============================================================================================
// PROBLEMA 2. Vender sin vender lo que no hay
//  Escribe venderUnidad(PDO $pdo, int $producto, int $tienda): bool que reste UNA unidad solo si queda
//  alguna, con una sola sentencia (sin leer antes), y devuelva si se ha podido vender. Prueba a vender dos
//  veces la consola (producto 1) de SUCURSAL1 (tienda 2), que tiene 1.
// =============================================================================================
titulo('Problema 2');
// completa aquí tu solución

// =============================================================================================
// PROBLEMA 3. Vaciar una tienda en otra
//  Escribe moverTodo(PDO $pdo, int $producto, int $origen, int $destino): int que lleve TODAS las unidades
//  del producto de la tienda de origen a la de destino y borre la fila de origen. Dentro de una
//  transacción: lee las unidades con FOR UPDATE (nadie puede venderlas mientras), borra la fila del origen
//  y suma en el destino (exista o no su fila). Devuelve las unidades movidas (0 si no había).
// =============================================================================================
titulo('Problema 3');
// completa aquí tu solución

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

// ----- Dejarlo como estaba ---------------------------------------------------------------------
$pdo->exec('UPDATE stocks SET unidades = 2 WHERE producto = 1 AND tienda = 1');
$pdo->exec('UPDATE stocks SET unidades = 1 WHERE producto = 1 AND tienda = 2');
$pdo->exec('DELETE FROM stocks WHERE producto = 15');
$pdo->exec('INSERT INTO stocks (producto, tienda, unidades) VALUES (15, 1, 2), (15, 3, 1)');
$pdo->exec("DELETE FROM familias WHERE cod LIKE 'ZZ_'");
ver('restaurado', [unidades($pdo, 1, 1), unidades($pdo, 1, 2), unidades($pdo, 15, 1), unidades($pdo, 15, 3)]); // [2, 1, 2, 1]
