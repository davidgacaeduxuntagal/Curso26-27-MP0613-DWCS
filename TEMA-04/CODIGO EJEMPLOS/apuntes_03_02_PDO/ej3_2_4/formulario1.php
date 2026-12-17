<?php
// formulario1.php — Unidades del producto en cada tienda, cada una con su formulario para modificarlas

// Aunque la consulta preparada ya impide la inyección SQL, validamos el dato para dar un mensaje claro
$codigo = filter_input(INPUT_POST, 'producto', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

if (!$codigo) {
    echo "<div class='alert alert-danger'>El producto elegido no es válido.</div>";
    pintarBoton();
} else {
    $consulta  = "SELECT unidades, tienda, producto, tiendas.nombre AS nombreTienda
                  FROM stocks INNER JOIN tiendas ON stocks.tienda = tiendas.id
                  WHERE producto = :prod
                  ORDER BY tiendas.nombre";
    $consulta1 = "SELECT nombre, nombre_corto FROM productos WHERE id = :id";

    try {
        $stmt  = $conProyecto->prepare($consulta);
        $stmt1 = $conProyecto->prepare($consulta1);
        $stmt->execute([':prod' => $codigo]);       // los valores de los parámetros, en un array
        $stmt1->execute([':id' => $codigo]);
        $fila = $stmt1->fetch(PDO::FETCH_OBJ);      // una fila como mucho: no hace falta while
    } catch (PDOException $e) {
        die('Error al recuperar el producto o sus unidades: ' . e($e->getMessage()));
    }

    if ($fila === false) {
        echo "<div class='alert alert-warning'>No existe ningún producto con ese código.</div>";
        pintarBoton();
    } else {
        echo "<h4 class='mt-3 mb-3 text-center'>Unidades del producto: " . e($fila->nombre) . ' (' . e($fila->nombre_corto) . ')</h4>';
        pintarBoton();
        echo "<table class='table table-striped table-dark'>";
        echo "<thead><tr class='fw-bold'><th class='text-center'>Nombre tienda</th><th>Unidades</th>";
        echo "<th class='text-center'>Acciones</th></tr></thead>";
        echo "<tbody>";
        while ($filas = $stmt->fetch(PDO::FETCH_OBJ)) {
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
    // Cerramos las sentencias y la conexión
    $stmt = $stmt1 = null;
}
$conProyecto = null;
