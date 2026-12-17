<?php
// crear.php — Alta de un producto: muestra el formulario y, al enviarlo, guarda los datos
require_once 'conexion.php';

$errores = [];
$datos = ['nombre' => '', 'nombre_corto' => '', 'pvp' => '', 'familia' => '', 'descripcion' => ''];

if (isset($_POST['enviar'])) {      // han enviado datos: los validamos y, si están bien, los guardamos
    include 'crear_guardardatos.php';   // si todo va bien, redirige al listado y no vuelve
}

$titulo = 'Crear producto';
require 'cabecera.php';
if ($errores) {
    pintarErrores($errores);
}
include 'crear_formularioalta.php';     // primera vez, o datos con errores (formulario "pegajoso")
$conProyecto = null;
?>
</div>
</body>
</html>
