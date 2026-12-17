<?php
/*
 * >>> PASO 1 de 6: descomposición del problema (solo TODOs, sin código PHP) <<<
 *
 * TAREA-04 MEDIA: La colección de cómics de Carlos
 *  - index.php: listado paginado (10 por página) con filtro por editorial y orden elegido de una lista blanca.
 *    formulario.php: alta (sin id) y edición (?id=N). borrar.php: borrado, solo por POST.
 *  - Comic.php es la clase de un cómic; ComicRepositorio.php tiene todo el SQL (PDO, consultas preparadas y
 *    FETCH_CLASS); funciones.php, las ayudas; conexion.php y config.php, la conexión. Base de datos: ../comics.sql
 *  - Después de crear, editar o borrar se redirige aquí con ?msg=clave (PRG): el texto sale de una lista fija.
 */
// TODO: incluir la conexión, el repositorio (que incluye Comic.php) y las funciones de ayuda

// TODO: crear el repositorio con la conexión PDO

// TODO: mensaje después de redirigir (PRG): solo de la lista fija de funciones.php, nunca el texto de la URL

// TODO: resumen de la colección: número de cómics, leídos y valor total

// TODO: entrada de datos (GET): editorial (una que exista; si no, null = todas), orden (de la lista blanca) y página

// TODO: paginación: contar los cómics (con el filtro), calcular las páginas y dejar la página pedida dentro del rango

// TODO: consultar los cómics de la página: un array de objetos Comic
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

        <!-- TODO: tabla de cómics (título, número, editorial, año, precio y leído, con los métodos de Comic), o un aviso si no hay ninguno -->
                            <!-- TODO: acciones de cada fila: Editar (formulario.php?id=N) -->
                                <!-- TODO: Borrar: formulario POST a borrar.php con el id en un campo oculto y confirm() -->

        <!-- TODO: enlaces de paginación (Anterior, números y Siguiente) que conservan el filtro y el orden -->
    </main>
</body>

</html>
