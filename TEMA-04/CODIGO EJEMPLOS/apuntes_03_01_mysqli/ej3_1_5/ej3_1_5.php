<?php
/*
 * ej3_1_5 — Consultas preparadas con MySQLi (versión en varios ficheros)
 *
 * A partir de ej3_1_4: además de ver las unidades de un producto en cada tienda, se pueden modificar.
 * Cada fila de la tabla es un pequeño formulario con el nuevo número de unidades y, en campos ocultos,
 * los códigos de tienda (ct) y de producto (cp). La actualización usa una consulta preparada.
 *   - formulario1.php: consulta de las unidades (botón "enviar")
 *   - formulario2.php: actualización de las unidades (botón "enviar1")
 *   - formulario3.php: formulario para elegir el producto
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
    <title>Consultas preparadas en MySQLi</title>
</head>
<body style="background: antiquewhite">
<h3 class="text-center mt-2 fw-bold">Ejercicio resuelto</h3>
<div class="container mt-3">
<?php
if (isset($_POST['enviar'])) {          // hemos enviado el formulario para consultar las unidades
    include 'formulario1.php';
} elseif (isset($_POST['enviar1'])) {   // hemos enviado el formulario para modificar las unidades
    include 'formulario2.php';
} else {                                // no hemos enviado ningún formulario
    include 'formulario3.php';
}
?>
</div>
</body>
</html>
