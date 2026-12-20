<?php
/*
 * ej3_2_3.php — Conjuntos de resultados con PDO (versión en un único fichero)
 *
 * Es el ejercicio ej3_1_4 (unidades de un producto en cada tienda) hecho con PDO en lugar de MySQLi.
 * La carpeta ej3_2_3 tiene el mismo ejercicio repartido en varios ficheros (conexion.php, formularioN.php).
 */
// Hacemos la conexión (en un proyecto real, mejor en un fichero aparte y con require_once)
// Datos de conexión. getenv() lee una variable de entorno; si no existe, se usa el valor de la derecha de ?:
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
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- css para usar Bootstrap 5 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <title>Conjuntos de resultados con PDO</title>
</head>
<body style="background: antiquewhite">
<h3 class="text-center mt-2 fw-bold">Ejercicio resuelto</h3>
<div class="container mt-3">
<?php
if (isset($_POST['enviar'])) {  // hemos enviado el formulario para consultar las unidades
    // Unidades del producto en cada tienda (query() + fetch(PDO::FETCH_OBJ))

    // Validamos el código como entero: así podemos usarlo en query() sin riesgo de inyección SQL.
    // Con datos de texto habría que usar una consulta preparada (apartado 3.2.4).
    $codigo = filter_input(INPUT_POST, 'producto', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

    if (!$codigo) {
        echo "<div class='alert alert-danger'>El producto elegido no es válido.</div>";
    } else {
        $consulta  = "SELECT unidades, tienda, producto, tiendas.nombre AS nombreTienda
                      FROM stocks INNER JOIN tiendas ON stocks.tienda = tiendas.id
                      WHERE producto = $codigo
                      ORDER BY tiendas.nombre";
        $consulta1 = "SELECT nombre, nombre_corto FROM productos WHERE id = $codigo";

        try {
            $consultaProducto = $conProyecto->query($consulta1);
            $consultaDatos    = $conProyecto->query($consulta);
        } catch (PDOException $e) {
            die('Error al recuperar el producto o sus unidades: ' . e($e->getMessage()));
        }

        $fila = $consultaProducto->fetch(PDO::FETCH_OBJ);   // una fila como mucho: no hace falta while
        if ($fila === false) {                              // fetch() devuelve false si no hay (más) filas
            echo "<div class='alert alert-warning'>No existe ningún producto con ese código.</div>";
        } else {
            echo "<h4 class='mt-3 mb-3 text-center'>Unidades del producto: " . e($fila->nombre) . ' (' . e($fila->nombre_corto) . ')</h4>';
            echo "<table class='table table-striped table-dark'>";
            echo "<thead><tr class='fw-bold'><th class='text-center'>Nombre tienda</th><th class='text-center'>Unidades</th></tr></thead>";
            echo "<tbody>";
            while ($filas = $consultaDatos->fetch(PDO::FETCH_OBJ)) {
                echo "<tr class='text-center'><td>" . e($filas->nombreTienda) . "</td><td>" . e($filas->unidades) . "</td></tr>";
            }
            echo "</tbody>";
            echo "</table>";
        }
    }
    pintarBoton();
    // Cerramos la conexión (y los resultados)
    $consultaProducto = $consultaDatos = null;
    $conProyecto = null;
} else {                        // no hemos enviado ningún formulario
    // Formulario para elegir el producto (se rellena con los productos de la base de datos)
    try {
        $datos = $conProyecto->query("SELECT id, nombre FROM productos ORDER BY nombre");
    } catch (PDOException $e) {
        die('Error al recuperar los productos: ' . e($e->getMessage()));
    }
?>
<form name="f1" action="<?= e($_SERVER['PHP_SELF']) ?>" method="POST">
        <div class="mb-3">
            <label for="p" class="form-label fw-bold">Elige un producto</label>
            <select class="form-select" id="p" name="producto">
<?php
    while ($filas = $datos->fetch(PDO::FETCH_OBJ)) {
        echo "<option value='" . e($filas->id) . "'>" . e($filas->nombre) . "</option>\n";
    }
    // Cerramos la conexión
    $datos = null;
    $conProyecto = null;
?>
            </select>
        </div>
        <div class="mt-2">
            <input type="submit" class="btn btn-info me-3" value="Consultar stock" name="enviar">
        </div>
</form>
<?php
}
?>
</div>
</body>
</html>
