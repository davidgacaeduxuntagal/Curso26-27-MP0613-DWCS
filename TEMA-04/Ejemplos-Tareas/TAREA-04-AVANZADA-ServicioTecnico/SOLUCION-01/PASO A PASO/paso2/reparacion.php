<?php
/*
 * >>> PASO 2 de 7: conexión PDO, estados y eventos con sus nombres, y el listado con un contador por estado (GROUP BY) y filtro <<<
 *
 * TAREA-04 AVANZADA: Servicio técnico
 *  reparacion.php?id=N — La ficha de una reparación: sus datos, su presupuesto, las operaciones que admite en su
 *  estado (salen de la tabla del autómata) y su historial. Los botones mandan por POST el evento y la versión.
 */
// TODO: incluir bd.php, automata.php y plantilla.php

// TODO: el id llega por GET: si no es el de una reparación, se vuelve al listado

// TODO: un evento (POST): solo los que puede mandar el navegador, y siempre con la versión de la página; transitar() hace el resto

// TODO: las consultas de la ficha: las piezas del presupuesto y el historial
// TODO: los eventos que admite el estado: las celdas de su fila de la tabla que no son ---

// TODO: la página: los datos de la reparación y su estado
?>

<!-- TODO: el presupuesto (si lo tiene): diagnóstico, piezas, mano de obra y total -->

<!-- TODO: las operaciones: un formulario por cada evento que admite el estado (evento y versión viajan con el botón y en un campo oculto) -->
<!-- TODO: Presupuestar: diagnóstico, mano de obra y cuántas unidades de cada pieza del catálogo -->

<!-- TODO: el historial: una fila por transición (de qué estado a cuál, con qué evento) -->
<?php
