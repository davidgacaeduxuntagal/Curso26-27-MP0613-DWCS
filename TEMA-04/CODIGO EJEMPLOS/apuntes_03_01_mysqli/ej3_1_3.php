<?php
/*
 * ej3_1_3.php — Transacciones con MySQLi
 *
 * La tienda 1 (CENTRAL) tiene 2 unidades del producto 3DSNG y la tienda 3 (SUCURSAL2) ninguna.
 * Movemos UNA unidad de la tienda 1 a la tienda 3 dentro de una transacción:
 *   - UPDATE: la tienda 1 pasa a tener 1 unidad;
 *   - INSERT: se crea la fila de stock de la tienda 3 con 1 unidad.
 * O se hacen las dos cosas o ninguna.
 *
 * Ejecútalo dos veces: la segunda vez el INSERT falla (la fila (producto, tienda) ya existe: clave primaria
 * duplicada, error 1062), se deshace también el UPDATE y la base de datos queda como estaba.
 * Para volver a empezar, carga otra vez datos/proyecto.sql y datos/datosProyecto.sql.
 *
 * Se puede ejecutar en el navegador o en la terminal: php ej3_1_3.php
 */

// Datos de conexión. getenv() lee una variable de entorno; si no existe, se usa el valor de la derecha de ?:
$host   = getenv('DB_HOST') ?: 'localhost';
$puerto = (int) (getenv('DB_PUERTO') ?: 3306);      // en algunos XAMPP el puerto es 3307

// Desde PHP 8.1 mysqli lanza una excepción (mysqli_sql_exception) cuando algo falla. Lo dejamos explícito:
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

// Hacemos la conexión
try {
    $conProyecto = new mysqli($host, 'gestor', 'secreto', 'proyecto', $puerto);
    $conProyecto->set_charset('utf8mb4');
} catch (mysqli_sql_exception $e) {
    die('<p>Error en la conexión: ' . htmlspecialchars($e->getMessage()) . '</p>');
}

$update = "UPDATE stocks SET unidades = 1
           WHERE producto = (SELECT id FROM productos WHERE nombre_corto = '3DSNG') AND tienda = 1";

// Fíjate en este INSERT: el SELECT devuelve el id del producto 3DSNG junto con los valores fijos 3 y 1, es decir,
// equivale a INSERT INTO stocks (producto, tienda, unidades) VALUES (1, 3, 1)
$insert = "INSERT INTO stocks (producto, tienda, unidades)
           SELECT id, 3, 1 FROM productos WHERE nombre_corto = '3DSNG'";

try {
    // Iniciamos la transacción (equivale a autocommit(false) hasta el commit o el rollback)
    $conProyecto->begin_transaction();

    $conProyecto->query($update);
    $conProyecto->query($insert);     // la segunda vez lanza mysqli_sql_exception (1062: clave duplicada)

    // Si hemos llegado aquí, todo ha ido bien: confirmamos los cambios
    $conProyecto->commit();
    echo "<p>Los cambios se han realizado correctamente.</p>\n";
} catch (mysqli_sql_exception $e) {
    // Algo ha fallado: deshacemos TODO lo hecho en la transacción
    $conProyecto->rollback();
    echo "<p>No se han podido realizar los cambios (error {$e->getCode()}).</p>\n";
} finally {
    $conProyecto->close();
}
// Un fichero que solo tiene código PHP no lleva etiqueta de cierre: así no se cuela ningún espacio en la salida
