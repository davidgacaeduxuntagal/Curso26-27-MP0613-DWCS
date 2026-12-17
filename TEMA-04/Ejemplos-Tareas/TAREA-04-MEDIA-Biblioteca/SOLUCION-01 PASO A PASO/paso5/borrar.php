<?php
/*
 * borrar.php — Borrado de un libro (solo por POST, desde el botón Borrar del listado)
 *  Solo se borra si no tiene ejemplares prestados. Muestra el resultado y un botón para volver.
 */
// incluir bd.php y plantilla.php
require_once __DIR__ . '/bd.php';
require_once __DIR__ . '/plantilla.php';

// solo por POST: si se abre con GET (escribiendo la dirección), redirigir al listado
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirigir('index.php');
}

// borrar el libro si no tiene ejemplares prestados y preparar el mensaje del resultado
$id = idValido($_POST['id'] ?? null);
$libro = $id === null ? null : libro($id);
if ($libro === null) {
    $mensaje = 'Ese libro no existe';
    $tipo = 'warning';
} elseif (borrarLibro($id)) {
    $mensaje = "Se ha borrado «{$libro['titulo']}»";     // con llaves: « y » no se confunden con el nombre
    $tipo = 'success';
} else {
    $prestados = $libro['ejemplares'] - $libro['disponibles'];
    $hay = $prestados === 1 ? 'hay 1 ejemplar prestado' : "hay $prestados ejemplares prestados";
    $mensaje = "No se puede borrar «{$libro['titulo']}»: $hay";
    $tipo = 'danger';
}
?>
<!-- cabecera, mensaje del resultado, botón Volver y pie -->
<?php cabecera('Borrar un libro') ?>
<?php alerta($mensaje, $tipo) ?>
<p><a href="index.php" class="btn btn-secondary">Volver al listado</a></p>
<?php pie() ?>
