<?php
// formulario1.php — Unidades del producto elegido en cada tienda

// El código del producto llega del formulario y el usuario lo puede cambiar: lo validamos como entero.
// Así es imposible "inyectar" SQL. La solución general son las consultas preparadas (apartado 3.1.5).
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

    $fila = $resultado1->fetch_assoc();   // esta consulta devuelve una fila como mucho: no hace falta while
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
