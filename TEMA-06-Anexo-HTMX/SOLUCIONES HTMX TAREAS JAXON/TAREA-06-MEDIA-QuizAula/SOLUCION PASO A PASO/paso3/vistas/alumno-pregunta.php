<?php
/*
 * vistas/alumno-pregunta.php: el bloque "pregunta" de la pantalla del alumno (lo dibuja alumno.php al cargar y lo
 * envía pantalla.php a htmx). Cada opción es un botón con hx-post a pantalla.php; el div que los contiene añade a
 * la petición la acción y el número de la pregunta (hx-vals, que se hereda) y desactiva los cuatro botones mientras
 * la respuesta va de camino (hx-disabled-elt). Qué pregunta está abierta y si se admite la respuesta lo decide el
 * servidor. Datos: $partida (Partida), $pregunta (Pregunta, la actual) y $mia (?array: su respuesta a esa pregunta).
 */
?>
<!-- TODO: terminada: un mensaje; preparada: que se prepare; abierta y sin responder: un botón por opción (su name es opcion y su value, la letra) dentro de un div con la acción y el número de la pregunta (hx-vals); abierta y respondida: su respuesta; cerrada: la correcta y su resultado -->
