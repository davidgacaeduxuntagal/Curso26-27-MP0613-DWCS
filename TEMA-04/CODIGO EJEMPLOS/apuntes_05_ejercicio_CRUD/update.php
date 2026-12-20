<?php
// update.php — Modificación de un producto: update.php?id=N muestra el formulario con sus datos y lo guarda
require_once 'conexion.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if (!$id) {                          // si no llega un id válido volvemos al listado
    irA('listado.php');
}

try {
    $stmt1 = $conProyecto->prepare('SELECT * FROM productos WHERE id = :i');
    $stmt1->execute([':i' => $id]);
    $producto = $stmt1->fetch();     // no hace falta while: devuelve una fila como mucho
} catch (PDOException $ex) {
    error_log($ex->getMessage());
    die('Error al recuperar el producto.');
}
if ($producto === false) {           // por si alguien cambia a mano el id de la URL
    irA('listado.php?msg=noexiste');
}

$errores = [];
// Datos que se muestran en el formulario: los de la base de datos...
$datos = [
    'nombre'       => $producto->nombre,
    'nombre_corto' => $producto->nombre_corto,
    'pvp'          => $producto->pvp,
    'familia'      => $producto->familia,
    'descripcion'  => (string) $producto->descripcion,
];
if (isset($_POST['enviar'])) {       // ...o los enviados, si se ha pulsado "Modificar"
    include 'update_guardardatos.php';   // si todo va bien, redirige al listado y no vuelve
}

$titulo = 'Modificar producto';
require 'cabecera.php';
if ($errores) {
    pintarErrores($errores);
}
include 'update_formularioproducto.php';
$conProyecto = null;
?>
</div>
</body>
</html>
