<?php
/*
 * detalle.php?id=N — Todos los datos de un libro y sus préstamos
 *  Si el id no es válido o el libro no existe, vuelve al listado.
 */
// TODO: incluir bd.php y plantilla.php

// TODO: comprobar el id (GET): entero >= 1 y de un libro que existe; si no, redirigir al listado

// TODO: mensaje después de redirigir (msg de la URL, solo de la lista fija)

// TODO: acciones (POST): prestar (validar el lector) o devolver, cada una en su transacción; si va bien, redirigir (PRG)

// TODO: préstamos sin devolver de este libro
?>
<!-- TODO: cabecera con el título del libro -->

<!-- TODO: mensaje de la operación anterior -->

<!-- TODO: datos del libro: ISBN con guiones, autor, género, año ("desconocido" si es NULL), ejemplares y disponibles -->

<!-- TODO: préstamos sin devolver: lector, fecha, días (en rojo si son más de DIAS_PRESTAMO) y botón Devolver -->

<p class="mt-4">
    <a href="index.php" class="btn btn-secondary">Volver al listado</a>
    <!-- TODO: botón Editar -->
</p>

<!-- TODO: pie -->
