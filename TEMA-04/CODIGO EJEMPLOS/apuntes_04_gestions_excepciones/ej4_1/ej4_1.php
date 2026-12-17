<?php
/*
 * ej4_1 — Control de excepciones con PDO (versión en varios ficheros)
 *
 * Es ej3_2_4 con control de excepciones en la conexión y en todas las consultas: si algo falla, la página no
 * se interrumpe con un error fatal, sino que se desactiva el formulario y se muestra el error al final.
 *   - conexion.php:    conexión dentro de try/catch; $error y $mensaje guardan lo ocurrido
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
    <title>Excepciones con PDO</title>
</head>
<body style="background: antiquewhite">
<h3 class="text-center mt-2 fw-bold">Ejercicio resuelto</h3>
<div class="container mt-3">
<?php
if (isset($_POST['enviar']) && !$error) {          // hemos enviado el formulario para consultar las unidades
    include 'formulario1.php';
} elseif (isset($_POST['enviar1']) && !$error) {   // hemos enviado el formulario para modificar las unidades
    include 'formulario2.php';
} else {                                           // no hemos enviado ningún formulario (o no hay conexión)
    include 'formulario3.php';
}
?>
</div>
<?php
if ($error) {
    echo "<div class='container mt-3'><p class='text-danger fw-bold'>" . e($mensaje) . "</p></div>";
}
?>
</body>
</html>
