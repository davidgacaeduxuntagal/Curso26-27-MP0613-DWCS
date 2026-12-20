<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Dos bloques de código PHP</title>
</head>
<body>
<?php $a = 1; ?>
<p>Página de prueba</p>
<?php $b = $a; ?>
<p>En el segundo bloque, $a sigue valiendo <?= $a ?> y $b vale <?= $b ?>.</p>
</body>
</html>
