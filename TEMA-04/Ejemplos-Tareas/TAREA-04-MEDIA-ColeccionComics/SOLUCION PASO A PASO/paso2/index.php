<?php
declare(strict_types=1);
/*
 * >>> PASO 2 de 6: conexión PDO, clase Comic y listado de todos los cómics con FETCH_CLASS <<<
 *
 * TAREA-04 MEDIA: La colección de cómics de Carlos
 *  - index.php: listado paginado (10 por página) con filtro por editorial y orden elegido de una lista blanca.
 *    formulario.php: alta (sin id) y edición (?id=N). borrar.php: borrado, solo por POST.
 *  - Comic.php es la clase de un cómic; ComicRepositorio.php tiene todo el SQL (PDO, consultas preparadas y
 *    FETCH_CLASS); funciones.php, las ayudas; conexion.php y config.php, la conexión. Base de datos: ../comics.sql
 *  - Después de crear, editar o borrar se redirige aquí con ?msg=clave (PRG): el texto sale de una lista fija.
 */
// incluir la conexión, el repositorio (que incluye Comic.php) y las funciones de ayuda
require_once __DIR__ . '/conexion.php';
require_once __DIR__ . '/ComicRepositorio.php';
require_once __DIR__ . '/funciones.php';

// crear el repositorio con la conexión PDO
$repo = new ComicRepositorio(conectar());

// TODO: mensaje después de redirigir (PRG): solo de la lista fija de funciones.php, nunca el texto de la URL

// TODO: resumen de la colección: número de cómics, leídos y valor total

// TODO: entrada de datos (GET): editorial (una que exista; si no, null = todas), orden (de la lista blanca) y página
$editorial = null;                       // provisional: todavía sin filtro, sin elegir el orden y sin páginas
$orden = 'titulo';
$pagina = 1;

// TODO: paginación: contar los cómics (con el filtro), calcular las páginas y dejar la página pedida dentro del rango

// consultar los cómics de la página: un array de objetos Comic
$comics = $repo->todos($pagina, $orden, $editorial);
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Colección de cómics</title>
    <link rel="stylesheet" href="estilos.css">
</head>

<body>
    <main>
        <h1>La colección de cómics de Carlos</h1>

        <!-- TODO: resumen: cuántos cómics hay, cuántos están leídos y cuánto vale la colección -->

        <!-- TODO: mensaje del resultado de la última operación (añadido, guardado, borrado...) -->

        <!-- TODO: enlace para añadir un cómic (formulario.php sin id) -->

        <!-- TODO: formulario de filtro (GET): desplegable de editoriales con "Todas" y desplegable de orden; recuerda lo elegido -->

        <!-- TODO: cuántos cómics cumplen el filtro y en qué página estamos -->

        <!-- tabla de cómics (título, número, editorial, año, precio y leído, con los métodos de Comic), o un aviso si no hay ninguno -->
        <?php if (!$comics): ?>
            <p class="mensaje aviso">No hay cómics que mostrar</p>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>Título</th>
                        <th class="num">Nº</th>
                        <th>Editorial</th>
                        <th class="num">Año</th>
                        <th class="num">Precio</th>
                        <th>Leído</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($comics as $comic): ?>
                        <tr<?= $comic->estaLeido() ? ' class="leido"' : '' ?>>
                            <td><?= e($comic->titulo) ?></td>
                            <td class="num"><?= $comic->numero ?></td>
                            <td><?= e($comic->nombreEditorial) ?></td>
                            <td class="num"><?= $comic->anio ?></td>
                            <td class="num"><?= e($comic->precioFormateado()) ?></td>
                            <td><?= $comic->estaLeido() ? 'Sí' : 'No' ?></td>
                            <!-- TODO: acciones de cada fila: Editar (formulario.php?id=N) -->
                                <!-- TODO: Borrar: formulario POST a borrar.php con el id en un campo oculto y confirm() -->
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>

        <!-- TODO: enlaces de paginación (Anterior, números y Siguiente) que conservan el filtro y el orden -->
    </main>
</body>

</html>
