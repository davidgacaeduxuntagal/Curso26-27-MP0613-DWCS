<?php
/*
 * >>> PASO 1 de 4: descomposición del problema (solo TODOs, sin código PHP) <<<
 *
 * TAREA-04 BÁSICA: La carta del Bar Baio
 *  - una única página (GET) que lee la carta de la base de datos barbaio con PDO, solo lectura
 *  - los filtros (categoría, solo vegetarianos, precio máximo) se aplican con UNA consulta preparada cuyo WHERE se
 *    construye añadiendo condiciones con marcadores
 *  - conexion.php: conectar(); consultas.php: el SQL; funciones.php: e(), euros()...; config.php: datos de conexión
 */

// TODO: incluir conexion.php, consultas.php y funciones.php

// TODO: valores iniciales: platos, categorías del select, categoría elegida, errores de los filtros y error de la base de datos

// TODO: 1) leer los filtros del formulario (GET): categoría, solo vegetarianos (un checkbox solo llega si está marcado) y precio máximo

// TODO: 2) validar el precio máximo: un número >= 0 (se admite la coma decimal); si no lo es, error y no se filtra por precio

// TODO: 3) consultar la base de datos; si salta una PDOException (servidor parado, contraseña...), mensaje amable sin detalles técnicos
    // TODO: 3a) categorías para el select y validar la elegida: un entero que esté en la lista; si no, error y toda la carta
    // TODO: 3b) platos disponibles que cumplen los filtros (buscarPlatos de consultas.php)

// TODO: 4) agrupar los platos por categoría y calcular el resumen: número de platos y precio medio
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Carta — Bar Baio</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
<header>
    <h1>Bar Baio</h1>
    <p>Rúa do Porto · Cocina gallega de siempre</p>
</header>

<main>
<!-- TODO: si la base de datos ha fallado, solo el mensaje amable; si no, el formulario y la carta -->

    <!-- TODO: formulario de filtros (GET y pegajoso): select de categorías desde la base de datos con "Todas", checkbox de vegetarianos y precio máximo -->

    <!-- TODO: errores de los filtros -->

    <!-- TODO: si ningún plato cumple los filtros, "No hay platos con esos filtros" -->

    <!-- TODO: la carta agrupada: un título y una tabla por categoría (un foreach dentro de otro) -->

    <!-- TODO: resumen al pie: número de platos mostrados y precio medio -->

</main>

<footer>Bar Baio · Rúa do Porto · Precios con IVA incluido</footer>
</body>
</html>
