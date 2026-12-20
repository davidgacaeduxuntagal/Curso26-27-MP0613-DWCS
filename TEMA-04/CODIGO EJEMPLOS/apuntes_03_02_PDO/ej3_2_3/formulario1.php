<?php
// formulario1.php — Unidades del producto en cada tienda (query() + fetch(PDO::FETCH_OBJ))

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
