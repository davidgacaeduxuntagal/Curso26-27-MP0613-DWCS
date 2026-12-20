<?php
/*
 * >>> PASO 1 de 6: descomposición del problema (solo TODOs, sin código PHP) <<<
 *
 * TAREA-04 MEDIA: El monedero de la cantina — alumno.php?id=N
 *  Ficha de un alumno: saldo, últimos movimientos y dos formularios POST (Recargar y Comprar) que se envían a
 *  esta misma página. Orden: 1) comprobar el id de la URL; 2) acción del botón pulsado: validar los campos y
 *  llamar a recargar() o comprar() (monedero.php), que hacen la transacción y lanzan excepciones; 3) si ha
 *  ido bien, redirigir (PRG); si no, preparar el mensaje de error; 4) leer los datos y escribir el HTML.
 */

// TODO: incluir los ficheros de apoyo (conexión, funciones de ayuda y consultas)

// TODO: conectar y comprobar el id de la URL: entero >= 1 de un alumno que existe; si no, al listado con un aviso

// TODO: productos para el formulario de compra, valores de los formularios (pegajosos), errores y aviso

// TODO: mensaje después de redirigir (?ok=recarga u ?ok=compra): solo claves de la lista fija

// TODO: acción Recargar (POST): validar el importe (de RECARGA_MIN a RECARGA_MAX, coma decimal, 2 decimales)
        // TODO: recargar (transacción en monedero.php); si va bien, redirigir (PRG); si no, un mensaje claro

// TODO: acción Comprar (POST): validar el producto (uno de la lista) y la cantidad (de 1 a CANTIDAD_MAX)
        // TODO: comprar (transacción con FOR UPDATE); cada excepción propia con su mensaje (las hijas, antes que la madre); si va bien, PRG

// TODO: datos que se muestran, leídos DESPUÉS de las acciones (así se ve el saldo real, también tras un error)

// TODO: resumen del monedero (recargado, gastado, lo que más compra) y saldo actual en el mensaje de la operación
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ficha del alumno — Monedero de la cantina</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
<header>
    <h1>Monedero de la cantina</h1>
    <p><a href="index.php">&larr; Volver al listado</a></p>
</header>
<main>
    <!-- TODO: nombre, curso y saldo del alumno -->

    <!-- TODO: aviso de que todo ha ido bien -->

    <!-- TODO: resumen: total recargado, total gastado (número de compras) y lo que más compra -->

    <div class="formularios">
        <section class="tarjeta">
            <h3>Recargar</h3>
            <!-- TODO: formulario Recargar (POST a esta página): importe y sus errores -->
        </section>

        <section class="tarjeta">
            <h3>Comprar</h3>
            <!-- TODO: formulario Comprar (POST a esta página): producto (select con precio y unidades o "agotado"), cantidad y errores -->
        </section>
    </div>

    <section>
        <h3>Últimos movimientos</h3>
        <!-- TODO: últimos movimientos: fecha, concepto ("Recarga" o "2 × Zumo de naranja") e importe (+ recarga, - compra) -->
    </section>
</main>
</body>
</html>
