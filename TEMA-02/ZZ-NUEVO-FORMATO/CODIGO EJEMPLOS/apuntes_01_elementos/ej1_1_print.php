<!DOCTYPE html>
<html lang="es">
<!-- Desarrollo web en entorno servidor -->
<!-- Características del lenguaje PHP -->
<!-- Ejemplo: utilización de print -->
<head>
    <meta charset="UTF-8">
    <title>Desarrollo Web</title>
</head>
<body>
<?php
$modulo = "DWCS";
print "<p>Módulo: ";
print $modulo;
print "</p>";            // la última sentencia antes del cierre puede ir sin punto y coma, pero mejor ponerlo

// Lo mismo con echo, que admite varios argumentos separados por comas
echo "<p>Módulo: ", $modulo, "</p>";

// print es una expresión que siempre vale 1; echo no devuelve nada
$resultado = print "<p>print devuelve 1</p>";
// La etiqueta corta de salida (signo = justo después de la apertura) equivale a "<?php echo" y
// está siempre disponible, aunque short_open_tag valga Off
echo "<p>Valor devuelto por print: $resultado</p>";
?>
<p>Módulo (con la etiqueta corta de salida): <?= $modulo ?></p>
</body>
</html>
