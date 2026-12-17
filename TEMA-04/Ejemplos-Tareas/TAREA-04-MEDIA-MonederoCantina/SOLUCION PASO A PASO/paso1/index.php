<?php
/*
 * >>> PASO 1 de 6: descomposición del problema (solo TODOs, sin código PHP) <<<
 *
 * TAREA-04 MEDIA: El monedero de la cantina — index.php
 *  Listado del alumnado con su saldo (cada nombre enlaza con su ficha, alumno.php?id=N) y de los productos de
 *  la cantina con su precio y las unidades que quedan. Esta página solo lee de la base de datos: las
 *  operaciones (recargar y comprar) se hacen en la ficha del alumno.
 */

// TODO: incluir los ficheros de apoyo (conexión, funciones de ayuda y consultas)

// TODO: conectar y leer el alumnado y los productos

// TODO: aviso si se llega desde la ficha de un alumno que no existe (?error=alumno; nunca se escribe el texto de la URL)
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Monedero de la cantina</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
<header>
    <h1>Monedero de la cantina</h1>
    <p>IES de Rodeira</p>
</header>
<main>
    <!-- TODO: aviso de error -->

    <section>
        <h2>Alumnado</h2>
        <!-- TODO: tabla del alumnado: nombre (enlace a alumno.php?id=N), curso y saldo (destacado si es 0) -->
    </section>

    <section>
        <h2>Productos</h2>
        <!-- TODO: tabla de productos: nombre, precio y unidades que quedan ("agotado" si no queda ninguna) -->
    </section>
</main>
</body>
</html>
