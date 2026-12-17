<?php
/*
 * ej4_1.php — Control de excepciones con PDO (versión en un único fichero)
 *
 * Es ej3_2_4 con control de excepciones en la conexión y en todas las consultas: si algo falla, la página no
 * se interrumpe con un error fatal, sino que se desactiva el formulario y se muestra el error al final.
 * La carpeta ej4_1 tiene el mismo ejercicio repartido en varios ficheros (conexion.php, formularioN.php).
 */
// Hacemos la conexión (en un proyecto real, mejor en un fichero aparte y con require_once)
// Si falla, no se detiene el script: se anota el error en $error y $mensaje y la página lo muestra al final.

$error   = false;
$mensaje = '';

// Datos de conexión. getenv() lee una variable de entorno; si no existe, se usa el valor de la derecha de ?:
$host   = getenv('DB_HOST') ?: 'localhost';
$puerto = getenv('DB_PUERTO') ?: '3306';            // en algunos XAMPP el puerto es 3307
$db     = 'proyecto';
$user   = 'gestor';
$pass   = 'secreto';
$dsn    = "mysql:host=$host;port=$puerto;dbname=$db;charset=utf8mb4";

try {
    // Las opciones se pueden pasar en el cuarto parámetro del constructor
    $conProyecto = new PDO($dsn, $user, $pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
} catch (PDOException $ex) {
    $error   = true;
    // En un servidor en producción el detalle técnico se guardaría con error_log() y el usuario solo vería
    // un mensaje genérico; aquí lo mostramos porque estamos aprendiendo.
    $mensaje = 'No se ha podido conectar con la base de datos: ' . $ex->getMessage();
    $conProyecto = null;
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
    <title>Excepciones con PDO</title>
</head>
<body style="background: antiquewhite">
<h3 class="text-center mt-2 fw-bold">Ejercicio resuelto</h3>
<div class="container mt-3">
<?php
if (isset($_POST['enviar']) && !$error) {          // hemos enviado el formulario para consultar las unidades
    // Unidades del producto en cada tienda, con control de excepciones

    $codigo = filter_input(INPUT_POST, 'producto', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    $fila   = false;
    $tiendas = [];

    if (!$codigo) {
        echo "<div class='alert alert-danger'>El producto elegido no es válido.</div>";
    } else {
        $consulta  = "SELECT unidades, tienda, producto, tiendas.nombre AS nombreTienda
                      FROM stocks INNER JOIN tiendas ON stocks.tienda = tiendas.id
                      WHERE producto = :prod
                      ORDER BY tiendas.nombre";
        $consulta1 = "SELECT nombre, nombre_corto FROM productos WHERE id = :id";

        // Un único try para las dos consultas: si falla cualquiera, saltamos al catch
        try {
            $stmt1 = $conProyecto->prepare($consulta1);
            $stmt1->execute([':id' => $codigo]);
            $fila = $stmt1->fetch(PDO::FETCH_OBJ);       // una fila como mucho: no hace falta while

            $stmt = $conProyecto->prepare($consulta);
            $stmt->execute([':prod' => $codigo]);
            $tiendas = $stmt->fetchAll(PDO::FETCH_OBJ);
        } catch (PDOException $ex) {
            $error   = true;
            $mensaje = 'Error al recuperar el producto o sus unidades: ' . $ex->getMessage();
        } finally {
            // finally se ejecuta siempre, haya excepción o no: buen sitio para liberar recursos
            $stmt = $stmt1 = null;
            $conProyecto = null;
        }

        if (!$error && $fila === false) {
            echo "<div class='alert alert-warning'>No existe ningún producto con ese código.</div>";
        } elseif (!$error) {
            echo "<h4 class='mt-3 mb-3 text-center'>Unidades del producto: " . e($fila->nombre) . ' (' . e($fila->nombre_corto) . ')</h4>';
            echo "<table class='table table-striped table-dark'>";
            echo "<thead><tr class='fw-bold'><th class='text-center'>Nombre tienda</th><th>Unidades</th>";
            echo "<th class='text-center'>Acciones</th></tr></thead>";
            echo "<tbody>";
            foreach ($tiendas as $filas) {
                // Un <form> no puede abarcar varias celdas: va dentro de una y el botón se asocia con form="..."
                $idForm = 'f-' . (int) $filas->tienda;
                echo "<tr class='text-center'><td>" . e($filas->nombreTienda) . "</td>";
                echo "<td><form id='$idForm' action='" . e($_SERVER['PHP_SELF']) . "' method='POST'>";
                echo "<input type='number' class='form-control' step='1' min='0' name='stock' value='" . e($filas->unidades) . "'>";
                echo '<input type="hidden" name="ct" value="' . e($filas->tienda) . '">';
                echo '<input type="hidden" name="cp" value="' . e($filas->producto) . '">';
                echo "</form></td>";
                echo "<td><input type='submit' form='$idForm' class='btn btn-warning ms-2' name='enviar1' value='Actualizar'></td>";
                echo "</tr>";
            }
            echo "</tbody>";
            echo "</table>";
        }
    }
    pintarBoton();
} elseif (isset($_POST['enviar1']) && !$error) {   // hemos enviado el formulario para modificar las unidades
    // Actualiza las unidades de un producto en una tienda, con control de excepciones

    // Los tres valores llegan del navegador (los ocultos también se pueden manipular): los validamos todos
    $codTienda   = filter_input(INPUT_POST, 'ct', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    $codProducto = filter_input(INPUT_POST, 'cp', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    $unidades    = filter_input(INPUT_POST, 'stock', FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]]);

    if (!$codTienda || !$codProducto || $unidades === false || $unidades === null) {
        echo "<p class='fw-bold text-danger mt-3'>Los datos recibidos no son válidos (las unidades deben ser un entero mayor o igual que 0).</p>";
    } else {
        $update = "UPDATE stocks SET unidades = :u WHERE producto = :p AND tienda = :t";
        try {
            $stmt = $conProyecto->prepare($update);
            $stmt->execute([':u' => $unidades, ':p' => $codProducto, ':t' => $codTienda]);
            // rowCount(): filas que han CAMBIADO (0 si no existe la fila... o si ya tenía esas unidades)
            if ($stmt->rowCount() === 0) {
                echo "<p class='fw-bold text-warning mt-3'>No existe stock de ese producto en esa tienda o ya tenía esas unidades.</p>";
            } else {
                echo "<p class='fw-bold text-success mt-3'>Unidades actualizadas correctamente.</p>";
            }
        } catch (PDOException $ex) {
            $error   = true;
            $mensaje = 'Error al actualizar las unidades: ' . $ex->getMessage();
        } finally {
            $stmt = null;
            $conProyecto = null;
        }
    }
    pintarBoton();
} else {                                           // no hemos enviado ningún formulario (o no hay conexión)
    // Formulario para elegir el producto; si hay errores se desactiva el botón
    $productos = [];
    if (!$error) {
        try {
            $stmt = $conProyecto->prepare("SELECT id, nombre FROM productos ORDER BY nombre");
            $stmt->execute();
            $productos = $stmt->fetchAll(PDO::FETCH_OBJ);
        } catch (PDOException $ex) {
            $error   = true;
            $mensaje = 'Error al recuperar los productos: ' . $ex->getMessage();
        } finally {
            $stmt = null;
            $conProyecto = null;
        }
    }
?>
<form name="f1" action="<?= e($_SERVER['PHP_SELF']) ?>" method="POST">
        <div class="mb-3">
            <label for="p" class="form-label fw-bold">Elige un producto</label>
            <select class="form-select" id="p" name="producto">
<?php foreach ($productos as $producto): ?>
                <option value="<?= e($producto->id) ?>"><?= e($producto->nombre) ?></option>
<?php endforeach; ?>
            </select>
        </div>
        <div class="mt-2">
            <!-- si hay errores, desactivamos el botón de enviar -->
            <input type="submit" class="btn btn-info me-3" value="Consultar stock" name="enviar"<?= $error ? ' disabled' : '' ?>>
        </div>
</form>
<?php
}
?>
</div>
<?php
if ($error) {
    echo "<div class='container mt-3'><p class='text-danger fw-bold'>" . e($mensaje) . "</p></div>";
}
?>
</body>
</html>
