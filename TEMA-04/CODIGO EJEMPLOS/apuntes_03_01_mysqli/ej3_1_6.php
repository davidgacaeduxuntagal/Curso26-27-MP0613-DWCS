<?php
/*
 * ej3_1_6.php — MySQLi moderno (PHP 8.1 y posteriores), paso a paso
 *
 * ENUNCIADO EJEMPLO: con la base de datos "proyecto", repasa las formas de consultar con MySQLi que conviene usar
 * hoy: fetch_all(), fetch_column(), consultas preparadas con get_result(), execute() con array (PHP 8.1),
 * execute_query() (PHP 8.2) y una transacción que se deshace. No cambia la base de datos.
 *
 * Ejecútalo en la terminal (php ej3_1_6.php) o en el navegador, y mejor aún con el depurador, línea a línea.
 * Los comentarios // indican lo que se obtiene con los datos de datosProyecto.sql.
 *
 * ENLACE: https://www.php.net/manual/es/book.mysqli.php
 */
if (PHP_SAPI !== 'cli') {
    header('Content-Type: text/plain; charset=UTF-8');     // en el navegador, que se vea como texto
}

$host   = getenv('DB_HOST') ?: 'localhost';
$puerto = (int) (getenv('DB_PUERTO') ?: 3306);           // en algunos XAMPP el puerto es 3307

// 1) Conexión. ENLACE: https://www.php.net/manual/es/mysqli.construct.php
//    Desde PHP 8.1 el modo de informe por defecto es MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT: los errores
//    lanzan mysqli_sql_exception. Lo dejamos escrito por si el código se ejecuta en un PHP antiguo.
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$con = new mysqli($host, 'gestor', 'secreto', 'proyecto', $puerto);
$con->set_charset('utf8mb4');                            // ENLACE: https://www.php.net/manual/es/mysqli.set-charset.php
echo "1) Conectado a un servidor ", $con->server_info, PHP_EOL;   // p. ej. 10.4.32-MariaDB

// 2) query() + fetch_all(): todas las filas de golpe en un array. ENLACE: https://www.php.net/manual/es/mysqli-result.fetch-all.php
$resultado = $con->query('SELECT id, nombre FROM productos ORDER BY nombre LIMIT 3');
$filas = $resultado->fetch_all(MYSQLI_ASSOC);            // sin argumento devuelve arrays numéricos (MYSQLI_NUM)
echo "2) ", count($filas), " filas; la primera: ", $filas[0]['nombre'], PHP_EOL;   // 3 filas; la primera: Acer AX3950 I5-650 4GB 1TB W7HP
$resultado->free();

// 3) fetch_column() (PHP 8.1): el valor de una columna de la siguiente fila. ENLACE: https://www.php.net/manual/es/mysqli-result.fetch-column.php
$total = $con->query('SELECT COUNT(*) FROM productos')->fetch_column();
echo "3) Hay $total productos", PHP_EOL;                 // Hay 26 productos

// 4) Consulta preparada clásica: prepare() + bind_param() + execute() + get_result()
//    ENLACE: https://www.php.net/manual/es/mysqli-stmt.get-result.php
$stmt = $con->prepare('SELECT nombre, pvp FROM productos WHERE familia = ? AND pvp < ? ORDER BY pvp');
$familia = 'CONSOL';
$precio  = 300.0;
$stmt->bind_param('sd', $familia, $precio);              // s = string, d = double
$stmt->execute();
$res = $stmt->get_result();                              // un mysqli_result, igual que el que devuelve query()
while ($p = $res->fetch_object()) {
    echo "4) $p->nombre: $p->pvp €", PHP_EOL;            // Nintendo 3DS negro: 270.00 € (la PS3 cuesta 380 €: no sale)
}
$stmt->close();

// 5) execute() con un array de valores (PHP 8.1): sin bind_param; todos se envían como cadenas
$stmt = $con->prepare('SELECT unidades FROM stocks WHERE producto = ? AND tienda = ?');
$stmt->execute([1, 1]);
echo "5) Unidades del producto 1 en la tienda 1: ", $stmt->get_result()->fetch_column(), PHP_EOL;   // 2
$stmt->close();

// 6) execute_query() (PHP 8.2): prepara, enlaza, ejecuta y devuelve el resultado en una sola llamada
//    ENLACE: https://www.php.net/manual/es/mysqli.execute-query.php
$caros = $con->execute_query('SELECT nombre_corto FROM productos WHERE pvp > ? ORDER BY pvp DESC LIMIT 3', [350]);
echo "6) Los tres más caros de más de 350 €: ", implode(', ', array_column($caros->fetch_all(MYSQLI_ASSOC), 'nombre_corto')), PHP_EOL;
// PBELLI810323, ACERAX3950, PS3320GB

// 7) Transacción que se deshace: insert_id y affected_rows. ENLACE: https://www.php.net/manual/es/mysqli.begin-transaction.php
$con->begin_transaction();
$con->execute_query('INSERT INTO tiendas (nombre, tlf) VALUES (?, ?)', ['SUCURSAL RÚA DO PORTO', '981000000']);
echo "7) insert_id = ", $con->insert_id, ", affected_rows = ", $con->affected_rows, PHP_EOL;
// insert_id = 4, affected_rows = 1 recién cargados los datos (el contador AUTO_INCREMENT no retrocede con rollback)
$con->rollback();                                        // deshacemos: la tienda nueva desaparece
echo "   Después del rollback hay ", $con->query('SELECT COUNT(*) FROM tiendas')->fetch_column(), " tiendas", PHP_EOL;   // 3

// 8) real_query() + store_result(): la forma "en dos pasos" de query(). ENLACE: https://www.php.net/manual/es/mysqli.real-query.php
if ($con->real_query('SELECT producto, unidades FROM stocks WHERE unidades < 2')) {
    $r = $con->store_result();                           // use_result() iría trayendo las filas según se piden
    echo "8) Stocks con menos de 2 unidades: ", $r->num_rows, PHP_EOL;   // 20
    $r->free();
}

$con->close();
