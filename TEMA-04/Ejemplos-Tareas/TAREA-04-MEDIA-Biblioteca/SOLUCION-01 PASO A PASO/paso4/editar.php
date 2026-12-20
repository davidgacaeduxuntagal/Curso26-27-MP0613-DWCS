<?php
/*
 * editar.php?id=N — Modificación de un libro
 *  GET: formulario con los datos del libro. POST: validar; si todo es correcto, UPDATE y redirigir al detalle.
 */
// incluir bd.php y plantilla.php
require_once __DIR__ . '/bd.php';
require_once __DIR__ . '/plantilla.php';

// comprobar el id (GET) y cargar el libro; si no existe, redirigir al listado
$id = idValido($_GET['id'] ?? null);
$actual = $id === null ? null : libro($id);
if ($actual === null) {
    redirigir('index.php');
}

// datos del formulario: los del libro al entrar (como texto); géneros para el select
$generos = generos();
$datos = [
    'isbn' => isbnConGuiones($actual['isbn']),
    'titulo' => $actual['titulo'],
    'autor' => $actual['autor'],
    'genero' => $actual['genero'],
    'anio' => (string) ($actual['anio'] ?? ''),
    'ejemplares' => (string) $actual['ejemplares'],
];
$errores = [];
$boton = 'Guardar los cambios';

// al enviar (POST): validar; si es correcto, UPDATE (sin quedarse con menos ejemplares que prestados) y redirigir
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach (array_keys($datos) as $campo) {
        $datos[$campo] = entrada($_POST, $campo);
    }
    [$libro, $errores] = validarLibro($datos, $generos);
    if (!$errores) {
        try {
            $error = actualizarLibro($id, $libro);
            if ($error === null) {
                redirigir("detalle.php?id=$id&msg=modificado");
            }
            $errores['ejemplares'] = $error;
        } catch (PDOException $e) {
            $errores = erroresBd($e);
        }
    }
}
?>
<!-- cabecera, formulario compartido (formulario.php) y pie -->
<?php cabecera('Editar «' . $actual['titulo'] . '»') ?>
<?php require __DIR__ . '/formulario.php' ?>
<?php pie() ?>
