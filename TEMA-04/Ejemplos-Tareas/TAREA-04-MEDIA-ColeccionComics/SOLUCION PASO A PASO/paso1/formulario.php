<?php
/*
 * formulario.php — Alta (formulario.php) y edición (formulario.php?id=N) de un cómic
 *  GET: el formulario vacío o con los datos del cómic. POST: validar; si todo es correcto, INSERT o UPDATE y
 *  redirigir al listado con un mensaje (PRG). Si hay errores, el formulario conserva lo escrito.
 *  El formulario no tiene action: se envía a la misma dirección, así que en la edición el ?id=N se conserva.
 */
// TODO: incluir la conexión, el repositorio y las funciones de ayuda; crear el repositorio

// TODO: datos iniciales: formulario vacío para un alta y las editoriales para el desplegable

// TODO: edición: si llega ?id=N, comprobarlo y cargar el cómic con buscar(); si no es válido o no existe, volver al listado

// TODO: al enviar (POST): leer y validar los datos; si son correctos, guardar y redirigir al listado (PRG)
        // TODO: guardar; si la base de datos lo rechaza por repetido (error 1062), avisar sin perder lo escrito
            // TODO: edición: UPDATE del cómic que tiene ese id
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cómic · Colección de cómics</title>
    <link rel="stylesheet" href="estilos.css">
</head>

<body>
    <main>
        <!-- TODO: título de la página ("Añadir un cómic" o "Editar «…»") -->

        <!-- TODO: error general (cómic repetido o fallo de la base de datos) -->

        <!-- TODO: formulario POST pegajoso: título, número, editorial (desplegable), año, precio y leído; cada campo con su error -->
    </main>
</body>

</html>
