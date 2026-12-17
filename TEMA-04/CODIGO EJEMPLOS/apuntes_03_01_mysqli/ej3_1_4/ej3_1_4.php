<?php
/*
 * ej3_1_4 — Conjuntos de resultados con MySQLi (versión en varios ficheros)
 *
 * Página que muestra las unidades de un producto en cada tienda. El producto se elige en un cuadro de
 * selección de un formulario que se envía a esta misma página.
 *   - conexion.php:   conexión y funciones auxiliares
 *   - formulario1.php: resultado de la consulta (se ha pulsado "Consultar stock")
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
    <title>Conjuntos de resultados en MySQLi</title>
</head>
<body style="background: antiquewhite">
<h3 class="text-center mt-2 fw-bold">Ejercicio resuelto</h3>
<div class="container mt-3">
<?php
if (isset($_POST['enviar'])) {
    include 'formulario1.php';
} else {
    include 'formulario2.php';
}
?>
</div>
</body>
</html>
