<?php
/*
 * ej3_1_5.php — Consultas preparadas con MySQLi (versión en un único fichero)
 *
 * A partir de ej3_1_4: además de ver las unidades de un producto en cada tienda, se pueden modificar.
 * Cada fila de la tabla es un pequeño formulario con el nuevo número de unidades y, en campos ocultos,
 * los códigos de tienda (ct) y de producto (cp). La actualización usa una consulta preparada.
 * La carpeta ej3_1_5 tiene el mismo ejercicio repartido en varios ficheros.
 */

// Hacemos la conexión (en un proyecto real, mejor en un fichero aparte y con require_once)
// Datos de conexión. getenv() lee una variable de entorno; si no existe, se usa el valor de la derecha de ?:
$host   = getenv('DB_HOST') ?: 'localhost';
$puerto = (int) (getenv('DB_PUERTO') ?: 3306);      // en algunos XAMPP el puerto es 3307

// Desde PHP 8.1 mysqli lanza mysqli_sql_exception cuando algo falla (lo dejamos explícito)
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $conProyecto = new mysqli($host, 'gestor', 'secreto', 'proyecto', $puerto);
    $conProyecto->set_charset('utf8mb4');            // misma codificación que la base de datos
} catch (mysqli_sql_exception $e) {
    // die() detiene la ejecución del script
    die('Error de conexión (' . $e->getCode() . '): ' . htmlspecialchars($e->getMessage()));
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

// Enlace para volver al formulario inicial
function pintarBoton(): void
{
    echo "<a href='" . e($_SERVER['PHP_SELF']) . "' class='btn btn-success mb-2'>Consultar otro artículo</a>";
}

// Muestra las unidades del producto en cada tienda (botón "enviar")
function consultarUnidades(mysqli $conProyecto): void
{
    $codProd = filter_input(INPUT_POST, 'producto', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    if (!$codProd) {
        echo "<div class='alert alert-danger'>El producto elegido no es válido.</div>";
        pintarBoton();
        cerrarConexion($conProyecto);
        return;                     // termina la función y sigue el resto de la página
    }

    $consulta1 = "SELECT nombre, nombre_corto FROM productos WHERE id = ?";
    $consulta  = "SELECT unidades, tienda, producto, tiendas.nombre AS nombreTienda
                  FROM stocks INNER JOIN tiendas ON stocks.tienda = tiendas.id
                  WHERE producto = ?
                  ORDER BY tiendas.nombre";

    try {
        // 1) Datos del producto. prepare() crea la sentencia y la prepara en un solo paso
        //    (stmt_init() + prepare() hace lo mismo en dos pasos, pero stmt_init() está obsoleto desde PHP 8.6)
        $stmt1 = $conProyecto->prepare($consulta1);
        $stmt1->bind_param('i', $codProd);          // 'i': el parámetro es un entero
        $stmt1->execute();
        $stmt1->bind_result($n, $nc);               // $n = nombre, $nc = nombre_corto
        $encontrado = $stmt1->fetch();              // true si hay fila; null si no hay ninguna
        $stmt1->close();

        if (!$encontrado) {
            echo "<div class='alert alert-warning'>No existe ningún producto con ese código.</div>";
            pintarBoton();
            cerrarConexion($conProyecto);
            return;
        }

        // 2) Unidades por tienda
        $stmt = $conProyecto->prepare($consulta);
        $stmt->bind_param('i', $codProd);
        $stmt->execute();
        $stmt->bind_result($u, $ct, $cp, $nt);      // unidades, código tienda, código producto, nombre tienda
    } catch (mysqli_sql_exception $e) {
        die('Error al recuperar el producto o sus unidades: ' . e($e->getMessage()));
    }

    echo "<h4 class='mt-3 mb-3 text-center'>Unidades del producto: " . e($n) . ' (' . e($nc) . ')</h4>';
    pintarBoton();
    echo "<table class='table table-striped table-dark'>";
    echo "<thead><tr class='fw-bold'><th class='text-center'>Nombre tienda</th><th>Unidades</th>";
    echo "<th class='text-center'>Acciones</th></tr></thead>";
    echo "<tbody>";

    while ($stmt->fetch()) {
        // El formulario va DENTRO de la celda (un <form> no puede abarcar varias celdas de una tabla).
        // El botón está en otra celda y se asocia al formulario con su atributo form.
        $idForm = "f-$ct";
        echo "<tr class='text-center'><td>" . e($nt) . "</td>";
        echo "<td><form id='$idForm' action='" . e($_SERVER['PHP_SELF']) . "' method='POST'>";
        echo "<input type='number' class='form-control' step='1' min='0' name='stock' value='" . e($u) . "'>";
        echo '<input type="hidden" name="ct" value="' . e($ct) . '">';
        echo '<input type="hidden" name="cp" value="' . e($cp) . '">';
        echo "</form></td>";
        echo "<td><input type='submit' form='$idForm' class='btn btn-warning ms-2' name='enviar1' value='Actualizar'></td>";
        echo "</tr>";
    }

    echo "</tbody>";
    echo "</table>";
    $stmt->close();
    cerrarConexion($conProyecto);
}

// Actualiza las unidades (botón "enviar1")
function actualizarUnidades(mysqli $conProyecto): void
{
    // Los tres valores llegan del navegador (los ocultos también se pueden manipular): los validamos todos
    $codTienda   = filter_input(INPUT_POST, 'ct', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    $codProducto = filter_input(INPUT_POST, 'cp', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    $unidades    = filter_input(INPUT_POST, 'stock', FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]]);

    if (!$codTienda || !$codProducto || $unidades === false || $unidades === null) {
        echo "<p class='fw-bold text-danger mt-3'>Los datos recibidos no son válidos (las unidades deben ser un entero mayor o igual que 0).</p>";
    } else {
        $update = "UPDATE stocks SET unidades = ? WHERE producto = ? AND tienda = ?";
        try {
            $stmt = $conProyecto->prepare($update);
            $stmt->bind_param('iii', $unidades, $codProducto, $codTienda);   // bind_param recibe VARIABLES (por referencia)
            $stmt->execute();
            // affected_rows: filas que han CAMBIADO (0 si no existe la fila... o si ya tenía esas unidades)
            if ($stmt->affected_rows === 0) {
                echo "<p class='fw-bold text-warning mt-3'>No existe stock de ese producto en esa tienda o ya tenía esas unidades.</p>";
            } else {
                echo "<p class='fw-bold text-success mt-3'>Unidades actualizadas correctamente.</p>";
            }
            $stmt->close();
        } catch (mysqli_sql_exception $e) {
            echo "<p class='fw-bold text-danger mt-3'>Error al actualizar las unidades: " . e($e->getMessage()) . "</p>";
        }
    }
    cerrarConexion($conProyecto);
    pintarBoton();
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
    <title>Consultas preparadas en MySQLi</title>
</head>
<body style="background: antiquewhite">
<h3 class="text-center mt-2 fw-bold">Ejercicio resuelto</h3>
<div class="container mt-3">
<?php
if (isset($_POST['enviar'])) {          // hemos enviado el formulario para consultar las unidades
    consultarUnidades($conProyecto);
} elseif (isset($_POST['enviar1'])) {   // hemos enviado el formulario para modificar las unidades
    actualizarUnidades($conProyecto);
} else {                                // no hemos enviado ningún formulario: elegir el producto
    $consulta = "SELECT id, nombre FROM productos ORDER BY nombre";
    try {
        $resultado = $conProyecto->query($consulta);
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
