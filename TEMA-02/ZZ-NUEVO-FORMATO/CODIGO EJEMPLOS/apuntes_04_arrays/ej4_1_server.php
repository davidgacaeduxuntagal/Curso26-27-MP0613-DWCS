<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contenido de $_SERVER con foreach</title>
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
    foreach ($_SERVER as $clave => $valor) {
        // Algunos valores de $_SERVER son arrays (por ejemplo argv en la terminal)
        $texto = is_array($valor) ? implode(' ', $valor) : (string) $valor;
        echo "<tr>";
        echo "<td>" . htmlspecialchars($clave) . "</td>";
        echo "<td>" . htmlspecialchars($texto) . "</td>";
        echo "</tr>\n";
    }
    ?>
    </tbody>
</table>
</body>
</html>
