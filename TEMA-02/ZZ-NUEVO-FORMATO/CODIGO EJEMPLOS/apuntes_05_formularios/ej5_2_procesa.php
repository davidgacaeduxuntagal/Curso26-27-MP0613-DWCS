<?php
/*
 * ej5_2_procesa.php — Validar en el servidor los datos de ej5_2_matricula.html
 * ENLACE: https://www.php.net/manual/es/function.filter-var.php
 * ENLACE: https://www.php.net/manual/es/filter.filters.validate.php
 *
 * Las validaciones del HTML (required, type="email", min...) se saltan fácilmente: el servidor tiene que
 * comprobarlo TODO otra vez. Los errores se guardan en un array y, si hay alguno, se muestran.
 */
declare(strict_types=1);

const MODULOS_VALIDOS = ['DWCS' => 'Desarrollo web en entorno servidor',
                         'DWEC' => 'Desarrollo web en entorno cliente',
                         'DIW'  => 'Diseño de interfaces web'];

// Comprueba que una cadena no esté vacía (después de quitar los espacios) ni sea demasiado larga
function comprobarCadena(string $valor, string $campo, int $maximo, array &$errores): void
{
    if ($valor === '') {
        $errores[] = "El campo $campo no puede estar vacío";
    } elseif (mb_strlen($valor) > $maximo) {
        $errores[] = "El campo $campo no puede tener más de $maximo caracteres";
    }
}

// Devuelve los módulos elegidos que sean válidos; si no hay ninguno, añade un error
function obtenerModulos(array &$errores): array
{
    $elegidos = $_POST['modulo'] ?? [];
    if (!is_array($elegidos)) {
        $elegidos = [];
    }
    // solo aceptamos los códigos que conocemos (un usuario puede enviar cualquier valor)
    $modulos = array_values(array_intersect($elegidos, array_keys(MODULOS_VALIDOS)));
    if (count($modulos) === 0) {
        $errores[] = "No has elegido ningún módulo, revísalo";
    }
    return $modulos;
}

$errores = [];
$nombre    = trim($_POST['nombre'] ?? '');
$apellidos = trim($_POST['apellidos'] ?? '');
$mail      = trim($_POST['mail'] ?? '');
comprobarCadena($nombre, "Nombre", 40, $errores);
comprobarCadena($apellidos, "Apellidos", 60, $errores);
if (filter_var($mail, FILTER_VALIDATE_EMAIL) === false) {
    $errores[] = "El correo electrónico no es válido";
}
// FILTER_VALIDATE_INT devuelve el entero o false; con options fijamos el rango permitido
$edad = filter_var($_POST['edad'] ?? '', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 120]]);
if ($edad === false) {
    $errores[] = "La edad debe ser un número entero entre 1 y 120";
}
$modulos = obtenerModulos($errores);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formularios</title>
</head>
<body style="background: gainsboro">
<?php
if (count($errores) > 0) {
    echo "<p>Ha habido " . count($errores) . " errores, estos han sido:</p>";
    echo "<ol>";
    foreach ($errores as $error) {
        echo "<li>" . htmlspecialchars($error) . "</li>";
    }
    echo "</ol>";
    echo "<p><a href='ej5_2_matricula.html'>Volver al formulario</a></p>";
} else {
    echo "<p>Sin errores. Los datos son:</p>";
    echo "Apellidos, nombre: " . htmlspecialchars($apellidos . ", " . $nombre);
    echo "<br>Correo electrónico: " . htmlspecialchars($mail);
    echo "<br>Edad: " . $edad . " años";
    echo "<br>Módulos matriculados:";
    echo "<ol>";
    foreach ($modulos as $codigo) {
        echo "<li>" . htmlspecialchars(MODULOS_VALIDOS[$codigo]) . "</li>";
    }
    echo "</ol>";
}
?>
</body>
</html>
