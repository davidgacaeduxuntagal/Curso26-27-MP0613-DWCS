<?php
/*
 * ej3_2_2.php — Transacciones con PDO
 *
 * La tienda 1 (CENTRAL) tiene 2 unidades del producto PAPYRE62GB y la tienda 2 (SUCURSAL1) ninguna.
 * Repartimos: la tienda 1 se queda con 1 unidad (UPDATE) y la tienda 2 recibe la otra (INSERT).
 * Para saber si cada sentencia ha hecho lo que esperábamos se mira el número de filas afectadas que
 * devuelve exec(): tiene que ser exactamente 1 en las dos.
 *
 * La segunda vez que lo ejecutes no cambia nada: el UPDATE afecta a 0 filas (ya había 1 unidad) y el INSERT
 * repetiría la clave primaria (producto, tienda). Se deshace la transacción entera, como en ej3_1_3.
 */

// Hacemos la conexión (en un proyecto real, mejor en un fichero aparte y con require_once)
$host   = getenv('DB_HOST') ?: 'localhost';
$puerto = getenv('DB_PUERTO') ?: '3306';            // en algunos XAMPP el puerto es 3307
$db     = 'proyecto';
$user   = 'gestor';
$pass   = 'secreto';
$dsn    = "mysql:host=$host;port=$puerto;dbname=$db;charset=utf8mb4";

try {
    $conProyecto = new PDO($dsn, $user, $pass);
    // Desde PHP 8.0 este ya es el modo por defecto; lo dejamos escrito para que se vea
    $conProyecto->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die('Error de conexión: ' . htmlspecialchars($e->getMessage()));
}
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- css para usar Bootstrap 5 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <title>Transacciones con PDO</title>
</head>
<body style="background: antiquewhite">
<h3 class="text-center mt-2 fw-bold">Ejercicio: transacción con PDO</h3>
<div class="container mt-3">
<?php
$update = "UPDATE stocks SET unidades = 1
           WHERE producto = (SELECT id FROM productos WHERE nombre_corto = 'PAPYRE62GB') AND tienda = 1";
// Equivale a INSERT INTO stocks (producto, tienda, unidades) VALUES (15, 2, 1)
$insert = "INSERT INTO stocks (producto, tienda, unidades)
           SELECT id, 2, 1 FROM productos WHERE nombre_corto = 'PAPYRE62GB'";

try {
    // Iniciamos la transacción: se desactiva el modo autocommit hasta commit() o rollBack()
    $conProyecto->beginTransaction();

    // exec() devuelve el número de filas afectadas (¡ojo! 0 no es un error para PDO, pero aquí sí lo es para nosotros)
    if ($conProyecto->exec($update) !== 1) {
        throw new RuntimeException('La tienda 1 no tenía las unidades esperadas');
    }
    if ($conProyecto->exec($insert) !== 1) {          // la segunda vez lanza PDOException (clave duplicada)
        throw new RuntimeException('No se ha podido crear el stock de la tienda 2');
    }

    // Si fue bien, confirmamos los cambios
    $conProyecto->commit();
    echo "<p class='text-primary fw-bold'>Los cambios se realizaron correctamente.</p>";
} catch (PDOException | RuntimeException $e) {
    // y en caso contrario los deshacemos (solo si la transacción sigue abierta)
    if ($conProyecto->inTransaction()) {
        $conProyecto->rollBack();
    }
    echo "<p class='text-danger fw-bold'>No se han podido realizar los cambios: " . htmlspecialchars($e->getMessage()) . "</p>";
}

// Cerramos la conexión
$conProyecto = null;
?>
</div>
</body>
</html>
