<?php
/*
 * crear.php — Alta de un libro
 *  GET: formulario vacío. POST: validar; si todo es correcto, INSERT y redirigir al detalle del libro nuevo.
 */
// incluir bd.php y plantilla.php
require_once __DIR__ . '/bd.php';
require_once __DIR__ . '/plantilla.php';

// datos del formulario: vacíos al entrar (1 ejemplar); géneros para el select
$generos = generos();
$datos = ['isbn' => '', 'titulo' => '', 'autor' => '', 'genero' => '', 'anio' => '', 'ejemplares' => '1'];
$errores = [];
$boton = 'Dar de alta';

// al enviar (POST): leer y validar los datos; si son correctos, INSERT y redirigir (PRG); ISBN repetido = error 1062
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach (array_keys($datos) as $campo) {
        $datos[$campo] = entrada($_POST, $campo);
    }
    [$libro, $errores] = validarLibro($datos, $generos);
    if (!$errores) {
        try {
            $id = insertarLibro($libro);
            redirigir("detalle.php?id=$id&msg=creado");
        } catch (PDOException $e) {
            $errores = erroresBd($e);
        }
    }
}
?>
<!-- cabecera, formulario compartido (formulario.php) y pie -->
<?php cabecera('Nuevo libro') ?>
<?php require __DIR__ . '/formulario.php' ?>
<?php pie() ?>
