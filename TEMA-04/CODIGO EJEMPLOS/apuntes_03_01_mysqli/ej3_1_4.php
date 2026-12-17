<?php
/*
 * ej3_1_4.php — Conjuntos de resultados con MySQLi (versión en un único fichero)
 *
 * Página que muestra las unidades de un producto en cada tienda. El producto se elige en un cuadro de
 * selección de un formulario que se envía a esta misma página.
 * La carpeta ej3_1_4 tiene el mismo ejercicio repartido en varios ficheros (conexión aparte, require_once).
 */

// Hacemos la conexión (en un proyecto real, mejor en un fichero aparte y con require_once)
$host   = getenv('DB_HOST') ?: 'localhost';
$puerto = (int) (getenv('DB_PUERTO') ?: 3306);      // en algunos XAMPP el puerto es 3307

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);   // errores = excepciones (por defecto desde PHP 8.1)
try {
    $conProyecto = new mysqli($host, 'gestor', 'secreto', 'proyecto', $puerto);
    $conProyecto->set_charset('utf8mb4');
} catch (mysqli_sql_exception $e) {
    die('Error de conexión (' . $e->getCode() . '): ' . htmlspecialchars($e->getMessage()));   // die() detiene el script
}

function cerrarConexion(mysqli $conexion): void
{
    $conexion->close();
}

// Escapa un valor para mostrarlo dentro del HTML (evita ataques XSS)
function e(mixed $valor): string
{
    return htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8');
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
    <title>Conjuntos de resultados en MySQLi</title>
</head>
<body style="background: antiquewhite">
<h3 class="text-center mt-2 fw-bold">Ejercicio resuelto</h3>
<div class="container mt-3">
<?php
if (isset($_POST['enviar'])) {
    // El código llega del formulario y el usuario lo puede cambiar: lo validamos como entero (adiós inyección SQL).
    // La solución general son las consultas preparadas (apartado 3.1.5).
    $codProd = filter_input(INPUT_POST, 'producto', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

    if (!$codProd) {
        echo "<div class='alert alert-danger'>El producto elegido no es válido.</div>";
    } else {
        $consulta1 = "SELECT nombre, nombre_corto FROM productos WHERE id = $codProd";
        $consulta  = "SELECT unidades, tiendas.nombre AS tienda
                      FROM stocks INNER JOIN tiendas ON stocks.tienda = tiendas.id
                      WHERE producto = $codProd
                      ORDER BY tiendas.nombre";
        try {
            $resultado1 = $conProyecto->query($consulta1);
            $resultado  = $conProyecto->query($consulta);
        } catch (mysqli_sql_exception $e) {
            die('Error al recuperar el producto o su stock: ' . e($e->getMessage()));
        }

        $fila = $resultado1->fetch_assoc();   // devuelve una fila como mucho: no hace falta while
        $resultado1->free();

        if ($fila === null) {                 // nadie nos asegura que el id exista
            echo "<div class='alert alert-warning'>No existe ningún producto con ese código.</div>";
        } else {
            echo "<h4 class='mt-3 mb-3 text-center'>Unidades del producto: ";
            echo e($fila['nombre']) . ' (' . e($fila['nombre_corto']) . ')';
            echo "</h4>";
            echo "<table class='table table-striped table-dark'>";
            echo "<thead><tr class='text-center fw-bold'><th>Nombre tienda</th><th>Stock</th></tr></thead>";
            echo "<tbody>";
            while ($filas = $resultado->fetch_assoc()) {
                echo "<tr><td>" . e($filas['tienda']) . "</td><td class='text-center'>" . e($filas['unidades']) . "</td></tr>";
            }
            echo "</tbody>";
            echo "</table>";
            if ($resultado->num_rows === 0) {
                echo "<p>No hay unidades de este producto en ninguna tienda.</p>";
            }
        }
        $resultado->free();
    }
    echo "<a href='" . e($_SERVER['PHP_SELF']) . "' class='btn btn-success mb-2'>Consultar otro artículo</a>";
    cerrarConexion($conProyecto);
} else {
    try {
        $resultado = $conProyecto->query("SELECT id, nombre FROM productos ORDER BY nombre");
    } catch (mysqli_sql_exception $e) {
        die('Error al recuperar los productos: ' . e($e->getMessage()));
    }
?>
    <form name="f1" action="<?= e($_SERVER['PHP_SELF']) ?>" method="POST">
        <div class="mb-3">
            <label for="p" class="form-label fw-bold">Elige un producto</label>
            <select class="form-select" id="p" name="producto">
<?php
    while ($fila = $resultado->fetch_assoc()) {
        echo "<option value='" . e($fila['id']) . "'>" . e($fila['nombre']) . "</option>\n";
    }
    $resultado->free();
    cerrarConexion($conProyecto);
?>
            </select>
        </div>
        <div class="mt-2">
            <input type="submit" class="btn btn-info me-3" value="Consultar stock" name="enviar">
        </div>
    </form>
<?php
} // fin else
?>
</div>
</body>
</html>
