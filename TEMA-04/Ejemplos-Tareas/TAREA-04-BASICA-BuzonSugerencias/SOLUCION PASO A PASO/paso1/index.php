<?php
/*
 * >>> PASO 1 de 4: descomposición del problema (solo TODOs, sin código PHP) <<<
 *
 * TAREA-04 BÁSICA: Buzón de sugerencias del IES de Rodeira
 *  - una sola página que se envía a sí misma por POST: formulario para dejar una sugerencia, listado de las
 *    últimas y un botón "+1" en cada una
 *  - el SQL está en conexion.php (PDO y consultas preparadas); las ayudas, en funciones.php; los datos de
 *    conexión, en config.php. La base de datos se crea con ../buzon.sql
 *  - después de guardar o de votar se redirige (PRG): recargar la página no repite la operación
 */

// TODO: incluir conexion.php (que a su vez incluye config.php y funciones.php)

// TODO: conectar con la base de datos (una sola conexión para toda la página)

// TODO: datos del formulario: vacíos al entrar; departamentos de la base de datos para el select

// TODO: botón "Enviar" (POST): leer y validar; si todo es correcto, INSERT preparado y redirigir con el id nuevo (PRG)

// TODO: botón "+1" (POST con el id en un campo oculto): validar el id, sumar el voto y comprobar con rowCount() que existía

// TODO: consultar las últimas sugerencias (después de guardar o de votar, para que se vean los cambios)

// TODO: total de sugerencias que hay en el buzón

// TODO: sugerencia recién creada (?nueva=N): un entero que además esté en el listado, para el mensaje y el resaltado
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buzón de sugerencias · IES de Rodeira</title>
    <link rel="stylesheet" href="estilos.css">
</head>

<body>
    <header class="cabecera">
        <h1>📮 Buzón de sugerencias</h1>
        <p>IES de Rodeira · Cuéntanos qué mejorarías en el instituto</p>
    </header>

    <main>
        <!-- TODO: mensaje "Sugerencia nº X registrada" (después de redirigir) y aviso general -->

        <!-- TODO: formulario POST (a index.php, sin ?nueva): select de departamentos de la BD, autor opcional, texto y valoración 1-5 con radio; pegajoso y con el error de cada campo -->

        <section>
            <h2>Últimas sugerencias</h2>
            <!-- TODO: total de sugerencias del buzón -->
            <!-- TODO: lista de sugerencias (o "Todavía no hay sugerencias"): departamento, estrellas, texto, autor o "Anónimo", fecha y votos -->
                <!-- TODO: resaltar la sugerencia recién creada (clase "nueva") -->
                        <!-- TODO: botón "+1": formulario POST con el id de la sugerencia en un campo oculto -->
        </section>
    </main>

    <footer class="pie">
        IES de Rodeira · La comisión de convivencia revisa las sugerencias cada semana.
    </footer>
</body>

</html>
