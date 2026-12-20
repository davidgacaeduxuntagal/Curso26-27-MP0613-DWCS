<?php
/*
 * ej5_1_procesa_post.php — Recoger los datos que llegan por POST (action de ej5_formulario.html)
 * ENLACE: https://www.php.net/manual/es/reserved.variables.post.php
 */
// ?? '' evita el aviso "Undefined array key" si alguien llama a la página sin enviar el formulario
$nombre = $_POST['nombre'] ?? '';
echo "Tu nombre es: " . htmlspecialchars($nombre);   // ¡siempre escapado antes de mostrarlo!
$totalModulos = 0;
// comprobamos si nos ha llegado algún módulo (si no se marca ninguna casilla, 'modulo' no existe)
if (isset($_POST['modulo']) && is_array($_POST['modulo'])) {
    $totalModulos = count($_POST['modulo']);          // los contamos
    echo "<br>Los módulos elegidos han sido: ";
    echo "<ol>";
    foreach ($_POST['modulo'] as $modulo) {            // los recorremos y mostramos
        echo "<li>" . htmlspecialchars($modulo) . "</li>";
    }
    echo "</ol>";
}
echo "<br>Has elegido un total de: $totalModulos módulos";
