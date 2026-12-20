<?php
// formulario1.php — Unidades del producto en cada tienda, cada una con su formulario para modificarlas

$codProd = filter_input(INPUT_POST, 'producto', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if (!$codProd) {
    echo "<div class='alert alert-danger'>El producto elegido no es válido.</div>";
    pintarBoton();
    cerrarConexion($conProyecto);
    return;                     // return en un fichero incluido: termina el include y sigue el script principal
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
