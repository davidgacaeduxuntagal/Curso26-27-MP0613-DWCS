<?php
/*
 * e05-BD.php
 *  BASES DE DATOS (5): TRANSACCIONES BIEN HECHAS
 *  Métodos y sentencias: beginTransaction, commit, rollBack, inTransaction, try/catch/finally,
 *  SAVEPOINT, SELECT ... FOR UPDATE, innodb_lock_wait_timeout, commit implícito (DDL), MyISAM
 *  (apartado 5 de los apuntes)
 *
 *  Una transacción agrupa varias sentencias para que se hagan TODAS o NINGUNA: mover unidades de una
 *  tienda a otra no puede quedarse a medias. Aquí está el patrón correcto, los fallos del ejemplo de los
 *  apuntes y lo que pasa cuando dos usuarios cambian el mismo dato a la vez.
 *
 *  Necesita la base de datos "proyecto" del tema (datos/proyecto-completo.sql) y MariaDB arrancado.
 *  Al final del fichero se devuelven las unidades a su sitio y se comprueba que todo queda como estaba.
 *
 *  Cómo trabajar este fichero:
 *   1. Pon un punto de ruptura en la primera línea de código y ejecuta en modo depuración.
 *   2. Avanza con F10 y observa en el panel VARIABLES cómo cambian las variables; usa F11 para entrar en
 *      transaccion() y en moverUnidades().
 *   3. Los comentarios a la derecha indican el resultado esperado.
 */
require_once __DIR__ . '/utilidades.php';

$pdo = conexionEjemplos();
const CONSOLA = 1;                              // producto 1: 3DSNG (Nintendo 3DS negro)
const CENTRAL = 1;
const SUCURSAL1 = 2;
const SUCURSAL2 = 3;

/** Unidades de un producto en una tienda (0 si no hay fila). */
function unidades(PDO $pdo, int $producto, int $tienda): int
{
    $consulta = $pdo->prepare('SELECT unidades FROM stocks WHERE producto = ? AND tienda = ?');
    $consulta->execute([$producto, $tienda]);
    return (int) $consulta->fetchColumn();                           // false (no hay fila) -> 0
}

$inicial = [unidades($pdo, CONSOLA, CENTRAL), unidades($pdo, CONSOLA, SUCURSAL1), unidades($pdo, CONSOLA, SUCURSAL2)];

// ---------------------------------------------------------------------------------------------
// autocommit — Sin transacción, cada sentencia se guarda en el acto
// ENLACE: https://www.php.net/manual/es/pdo.transactions.php
// ENUNCIADO EJEMPLO: Carlos cambia unas unidades y su compañera, desde otro ordenador, lo ve enseguida.
// NOTA: PDO trabaja en modo autocommit: cada sentencia es su propia transacción. Dentro de una
//       transacción, los cambios NO los ve nadie más hasta el commit (aislamiento). Lo comprobamos con
//       una segunda conexión, que hace de "otro usuario".
// ---------------------------------------------------------------------------------------------
titulo('autocommit y aislamiento');
$otroUsuario = conectar();
ver('¿en una transacción?', $pdo->inTransaction());                   // false
ver('unidades en CENTRAL', unidades($pdo, CONSOLA, CENTRAL));         // 2
$pdo->beginTransaction();
$pdo->exec('UPDATE stocks SET unidades = 10 WHERE producto = 1 AND tienda = 1');
ver('dentro de la transacción veo', unidades($pdo, CONSOLA, CENTRAL)); // 10
ver('el otro usuario ve', unidades($otroUsuario, CONSOLA, CENTRAL));  // 2 (aún no se ha confirmado)
$pdo->rollBack();
ver('tras rollBack veo', unidades($pdo, CONSOLA, CENTRAL));           // 2

// ---------------------------------------------------------------------------------------------
// El patrón correcto — try, commit, y rollBack en el catch
// ENLACE: https://www.php.net/manual/es/pdo.rollback.php
// ENUNCIADO EJEMPLO: cualquier operación de la tienda que toque varias filas o varias tablas.
// NOTA: con ERRMODE_EXCEPTION cualquier fallo salta al catch: allí se deshace y se RELANZA la excepción
//       (o se convierte en un mensaje) para que quien llamó sepa que no se ha hecho. Escribirlo una vez en
//       una función que recibe el trabajo como función anónima evita repetirlo (y olvidar el rollBack).
// ---------------------------------------------------------------------------------------------
titulo('El patrón de una transacción');
function transaccion(PDO $pdo, callable $trabajo): mixed
{
    $pdo->beginTransaction();
    try {
        $resultado = $trabajo($pdo);
        $pdo->commit();
        return $resultado;
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {                                  // (un DDL la habría cerrado ya)
            $pdo->rollBack();
        }
        throw $e;
    }
}

$total = transaccion($pdo, fn(PDO $bd) => (int) $bd->query('SELECT SUM(unidades) FROM stocks')->fetchColumn());
ver('trabajo sin cambios: total de unidades', $total);               // 58
verError('trabajo que falla', fn() => transaccion($pdo, function (PDO $bd) {
    $bd->exec('UPDATE stocks SET unidades = 10 WHERE producto = 1 AND tienda = 1');
    throw new RuntimeException('algo ha ido mal a mitad');
}));                                                                  // "RuntimeException: algo ha ido mal a mitad"
ver('CENTRAL sigue con', unidades($pdo, CONSOLA, CENTRAL));           // 2
ver('¿transacción abierta?', $pdo->inTransaction());                  // false

// ---------------------------------------------------------------------------------------------
// La trampa de if (!$pdo->exec(...)) — 0 filas no es un error
// ENLACE: https://www.php.net/manual/es/pdo.exec.php
// ENUNCIADO EJEMPLO: el ejercicio ej3_2_2 de los apuntes decide hacer rollBack si exec() devuelve "falso".
// NOTA: exec() devuelve el NÚMERO de filas cambiadas. Un UPDATE que no cambia nada devuelve 0, y !0 es
//       true: el código cree que ha fallado. Y con excepciones, si de verdad falla, exec() nunca llega a
//       devolver false: salta la excepción. Comprueba rowCount solo cuando tenga sentido para tu caso.
// ---------------------------------------------------------------------------------------------
titulo('La trampa de !exec()');
$pdo->beginTransaction();
$filas = $pdo->exec('UPDATE stocks SET unidades = 2 WHERE producto = 1 AND tienda = 1'); // ya tenía 2
$todoBien = true;
if (!$filas) {
    $todoBien = false;                                                // ¡lo da por fallido!
}
ver('filas cambiadas', $filas);                                       // 0
ver('el código de los apuntes decide', $todoBien ? 'commit' : 'rollBack (sin que haya fallado nada)'); // "rollBack (sin que haya fallado nada)"
$pdo->rollBack();

// ---------------------------------------------------------------------------------------------
// Aplicación: mover unidades de una tienda a otra
// ENLACE: https://mariadb.com/kb/en/insert-on-duplicate-key-update/
// ENUNCIADO EJEMPLO: el ejercicio ej3_1_3 de los apuntes: llevar una consola 3DSNG de CENTRAL a
//       SUCURSAL2, bien hecho (comprueba que hay unidades y sirve aunque el destino ya tenga fila).
// NOTA: el UPDATE resta solo si hay bastantes (unidades >= ?) y rowCount dice si lo ha hecho: así no hay
//       que leer antes y no hay hueco para que otro se adelante. El destino se suma con ON DUPLICATE KEY.
// ---------------------------------------------------------------------------------------------
titulo('Mover unidades');
function moverUnidades(PDO $pdo, int $producto, int $origen, int $destino, int $cantidad): void
{
    if ($cantidad <= 0 || $origen === $destino) {
        throw new InvalidArgumentException('Movimiento no válido');
    }
    transaccion($pdo, function (PDO $bd) use ($producto, $origen, $destino, $cantidad) {
        $restar = $bd->prepare('UPDATE stocks SET unidades = unidades - ? WHERE producto = ? AND tienda = ? AND unidades >= ?');
        $restar->execute([$cantidad, $producto, $origen, $cantidad]);
        if ($restar->rowCount() === 0) {
            throw new RuntimeException("No hay $cantidad unidades en la tienda de origen");
        }
        $sumar = $bd->prepare('INSERT INTO stocks (producto, tienda, unidades) VALUES (?, ?, ?) '
            . 'ON DUPLICATE KEY UPDATE unidades = unidades + VALUES(unidades)');
        $sumar->execute([$producto, $destino, $cantidad]);
    });
}

moverUnidades($pdo, CONSOLA, CENTRAL, SUCURSAL2, 1);
ver('CENTRAL / SUCURSAL2', [unidades($pdo, CONSOLA, CENTRAL), unidades($pdo, CONSOLA, SUCURSAL2)]);   // [1, 1]
moverUnidades($pdo, CONSOLA, CENTRAL, SUCURSAL2, 1);
ver('otra vez (el destino ya tiene fila)', [unidades($pdo, CONSOLA, CENTRAL), unidades($pdo, CONSOLA, SUCURSAL2)]); // [0, 2]
verError('sin unidades en el origen', fn() => moverUnidades($pdo, CONSOLA, CENTRAL, SUCURSAL2, 1)); // "RuntimeException: No hay 1 unidades en la tienda de origen"
verError('a una tienda que no existe', fn() => moverUnidades($pdo, CONSOLA, SUCURSAL2, 99, 1));     // "PDOException: SQLSTATE[23000]: Integrity constraint violation: 1452 Cannot add or update a child row: ..."
ver('SUCURSAL2 no ha perdido la unidad', unidades($pdo, CONSOLA, SUCURSAL2)); // 2 (el rollBack deshizo la resta)

// ---------------------------------------------------------------------------------------------
// Commit implícito — CREATE, ALTER, DROP... cierran la transacción
// ENLACE: https://mariadb.com/kb/en/sql-statements-that-cause-an-implicit-commit/
// ENUNCIADO EJEMPLO: un script de instalación crea una tabla y mete datos "en una transacción".
// NOTA: las sentencias que cambian la ESTRUCTURA (DDL) confirman lo anterior y terminan la transacción;
//       después rollBack() falla con "There is no active transaction" y lo insertado se queda. Las tablas
//       TEMPORARY no lo hacen. Y las tablas MyISAM no deshacen nada (solo InnoDB tiene transacciones).
// ---------------------------------------------------------------------------------------------
titulo('Commit implícito y MyISAM');
$pdo->exec('DROP TABLE IF EXISTS zz_ejemplo_e05');
$pdo->beginTransaction();
$pdo->exec("INSERT INTO familias (cod, nombre) VALUES ('ZZZ', 'Familia de prueba')");
$pdo->exec('CREATE TABLE zz_ejemplo_e05 (id INT)');                   // commit implícito
ver('¿sigue la transacción?', $pdo->inTransaction());                 // false
verError('rollBack', fn() => $pdo->rollBack());                       // "PDOException: There is no active transaction"
ver('la familia ZZZ se ha quedado', $pdo->query("SELECT COUNT(*) FROM familias WHERE cod = 'ZZZ'")->fetchColumn()); // 1
$pdo->exec("DELETE FROM familias WHERE cod = 'ZZZ'");                 // limpiamos a mano
$pdo->exec('DROP TABLE zz_ejemplo_e05');
$pdo->exec('CREATE TEMPORARY TABLE zz_myisam (id INT) ENGINE = MyISAM');
$pdo->beginTransaction();
$pdo->exec('INSERT INTO zz_myisam VALUES (1)');
$pdo->rollBack();
ver('filas en la tabla MyISAM tras rollBack', $pdo->query('SELECT COUNT(*) FROM zz_myisam')->fetchColumn()); // 1

// ---------------------------------------------------------------------------------------------
// Transacciones anidadas y SAVEPOINT
// ENLACE: https://mariadb.com/kb/en/savepoint/
// ENUNCIADO EJEMPLO: moverUnidades() se llama desde otra función que ya abrió una transacción.
// NOTA: PDO no anida: un segundo beginTransaction() lanza una excepción. Para deshacer solo una parte
//       existen los SAVEPOINT (con exec). Diseña las funciones para que no abran transacciones si las va a
//       llamar código que ya tiene una (o que reciban la decisión como parámetro).
// ---------------------------------------------------------------------------------------------
titulo('Anidadas y SAVEPOINT');
$pdo->beginTransaction();
verError('beginTransaction dentro de otra', fn() => $pdo->beginTransaction()); // "PDOException: There is already an active transaction"
$pdo->exec('UPDATE stocks SET unidades = 50 WHERE producto = 1 AND tienda = 2');
$pdo->exec('SAVEPOINT antes_de_borrar');
$pdo->exec('DELETE FROM stocks WHERE producto = 1');
ver('filas de la consola tras el DELETE', $pdo->query('SELECT COUNT(*) FROM stocks WHERE producto = 1')->fetchColumn()); // 0
$pdo->exec('ROLLBACK TO SAVEPOINT antes_de_borrar');
ver('tras volver al SAVEPOINT', $pdo->query('SELECT COUNT(*) FROM stocks WHERE producto = 1')->fetchColumn()); // 3
ver('el UPDATE de antes se mantiene', unidades($pdo, CONSOLA, SUCURSAL1)); // 50
$pdo->rollBack();
ver('tras rollBack de todo', unidades($pdo, CONSOLA, SUCURSAL1));    // 1

// ---------------------------------------------------------------------------------------------
// Concurrencia (1): la actualización perdida
// ENLACE: https://mariadb.com/kb/en/set-transaction/
// ENUNCIADO EJEMPLO: dos clientes compran a la vez la última consola de SUCURSAL1.
// NOTA: cada uno LEE las unidades (1), calcula 1 - 1 = 0 en PHP y ESCRIBE 0. Las dos compras "funcionan"
//       y se ha vendido una consola que no existía. La solución corta: que la cuenta la haga la base de
//       datos en una sola sentencia (unidades = unidades - 1 ... AND unidades >= 1) y mirar rowCount.
// ---------------------------------------------------------------------------------------------
titulo('Actualización perdida');
$clienteA = conectar();
$clienteB = conectar();
$leidasA = unidades($clienteA, CONSOLA, SUCURSAL1);                   // los dos leen a la vez
$leidasB = unidades($clienteB, CONSOLA, SUCURSAL1);
$clienteA->prepare('UPDATE stocks SET unidades = ? WHERE producto = 1 AND tienda = 2')->execute([$leidasA - 1]);
$clienteB->prepare('UPDATE stocks SET unidades = ? WHERE producto = 1 AND tienda = 2')->execute([$leidasB - 1]);
ver('leídas por A y por B', [$leidasA, $leidasB]);                    // [1, 1]
ver('unidades tras DOS ventas', unidades($pdo, CONSOLA, SUCURSAL1));  // 0 (debería haber fallado una)
$pdo->exec('UPDATE stocks SET unidades = 1 WHERE producto = 1 AND tienda = 2');  // lo dejamos como estaba
$vender = 'UPDATE stocks SET unidades = unidades - 1 WHERE producto = 1 AND tienda = 2 AND unidades >= 1';
ver('venta de A (atómica)', $clienteA->exec($vender));                // 1
ver('venta de B (atómica)', $clienteB->exec($vender));                // 0 (no quedaba: B avisa al cliente)
$pdo->exec('UPDATE stocks SET unidades = 1 WHERE producto = 1 AND tienda = 2');  // lo dejamos como estaba

// ---------------------------------------------------------------------------------------------
// Concurrencia (2): SELECT ... FOR UPDATE bloquea la fila
// ENLACE: https://mariadb.com/kb/en/for-update/
// ENUNCIADO EJEMPLO: cuando hay que leer, decidir en PHP y luego escribir (no cabe en un UPDATE).
// NOTA: dentro de una transacción, FOR UPDATE bloquea las filas leídas hasta el commit o el rollBack: otra
//       conexión que quiera leerlas con FOR UPDATE (o cambiarlas) ESPERA. Para no esperar 50 s (el valor
//       por defecto), B baja su innodb_lock_wait_timeout a 1 s y recibe el error 1205. Una lectura normal
//       (sin FOR UPDATE) no espera: ve el último dato confirmado.
// ---------------------------------------------------------------------------------------------
titulo('FOR UPDATE');
$clienteB->exec('SET SESSION innodb_lock_wait_timeout = 1');
$clienteA->beginTransaction();
$bloqueadas = $clienteA->query('SELECT unidades FROM stocks WHERE producto = 1 AND tienda = 2 FOR UPDATE')->fetchColumn();
ver('A lee y bloquea', $bloqueadas);                                 // 1
$clienteB->beginTransaction();
verError('B intenta lo mismo', fn() => $clienteB->query('SELECT unidades FROM stocks WHERE producto = 1 AND tienda = 2 FOR UPDATE')); // "PDOException: SQLSTATE[HY000]: General error: 1205 Lock wait timeout exceeded; try restarting transaction" (tras 1-2 s)
ver('B sin FOR UPDATE no espera', unidades($clienteB, CONSOLA, SUCURSAL1)); // 1
$clienteB->rollBack();
$clienteA->exec('UPDATE stocks SET unidades = unidades - 1 WHERE producto = 1 AND tienda = 2');
$clienteA->rollBack();                                                // (en una venta real: commit)
$clienteA = $clienteB = $otroUsuario = null;

// ---------------------------------------------------------------------------------------------
// Dejarlo todo como estaba
// ---------------------------------------------------------------------------------------------
titulo('Deshacer los movimientos');
moverUnidades($pdo, CONSOLA, SUCURSAL2, CENTRAL, 2);
$pdo->exec('DELETE FROM stocks WHERE producto = 1 AND tienda = 3 AND unidades = 0');
$final = [unidades($pdo, CONSOLA, CENTRAL), unidades($pdo, CONSOLA, SUCURSAL1), unidades($pdo, CONSOLA, SUCURSAL2)];
ver('CENTRAL, SUCURSAL1, SUCURSAL2', $final);                         // [2, 1, 0]
ver('igual que al principio', $final === $inicial);                   // true
