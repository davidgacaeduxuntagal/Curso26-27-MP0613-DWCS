<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contenido de $_SERVER con el puntero interno</title>
    <style>
        table { margin: auto; border-collapse: collapse; }
        th, td { border: 1px solid #333; padding: 2px 6px; }
        thead { background-color: grey; text-align: center; font-weight: bold; }
    </style>
</head>
<body>
<table>
    <thead>
    <tr><th>Clave</th><th>Valor</th></tr>
    </thead>
    <tbody>
    <?php
    $datos = $_SERVER;               // trabajamos con una copia
    reset($datos);
    while (($clave = key($datos)) !== null) {
        $valor = current($datos);
        $texto = is_array($valor) ? implode(' ', $valor) : (string) $valor;
        echo "<tr>";
        echo "<td>" . htmlspecialchars($clave) . "</td>";
        echo "<td>" . htmlspecialchars($texto) . "</td>";
        echo "</tr>\n";
        next($datos);
    }
    ?>
    </tbody>
</table>
</body>
</html>
