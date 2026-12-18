<?php
/*
 * ej5_1_procesa_get.php — Recoger los datos que llegan por GET (en la URL: ?nombre=...&modulo[]=...)
 * ENLACE: https://www.php.net/manual/es/reserved.variables.get.php
 */
// ?? '' evita el aviso "Undefined array key" si alguien llama a la página sin enviar el formulario
$nombre = $_GET['nombre'] ?? '';
echo "Tu nombre es: " . htmlspecialchars($nombre);   // ¡siempre escapado antes de mostrarlo!
$totalModulos = 0;
// comprobamos si nos ha llegado algún módulo (si no se marca ninguna casilla, 'modulo' no existe)
if (isset($_GET['modulo']) && is_array($_GET['modulo'])) {
    $totalModulos = count($_GET['modulo']);          // los contamos
    echo "<br>Los módulos elegidos han sido: ";
    echo "<ol>";
    foreach ($_GET['modulo'] as $modulo) {            // los recorremos y mostramos
        echo "<li>" . htmlspecialchars($modulo) . "</li>";
    }
    echo "</ol>";
}
echo "<br>Has elegido un total de: $totalModulos módulos";
