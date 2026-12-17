<?php
/*
 * ej3_2_3 — Conjuntos de resultados con PDO (versión en varios ficheros)
 *
 * Es el ejercicio ej3_1_4 (unidades de un producto en cada tienda) hecho con PDO en lugar de MySQLi.
 *   - conexion.php:    conexión y funciones auxiliares
 *   - formulario1.php: resultado de la consulta
 *   - formulario2.php: formulario para elegir el producto
 */
require_once 'conexion.php';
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
    include 'formulario1.php';
} else {                        // no hemos enviado ningún formulario
    include 'formulario2.php';
}
?>
</div>
</body>
</html>
