<?php
// formulario1.php — Unidades del producto en cada tienda, con control de excepciones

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
