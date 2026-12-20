<?php
/*
 * vistas/panel-partida.php: el bloque "partida" del panel del profesor (lo dibuja profesor.php al cargar y lo
 * envía panel.php a htmx). Sus botones hacen un POST de htmx a panel.php: name="accion" y value dicen qué botón es
 * (htmx envía el name/value del botón pulsado) y hx-vals añade otros datos. La respuesta llega fuera de banda.
 * Datos: $ultima (?Partida, la última partida), $partida (?Partida, la misma si sigue en curso), $pregunta (?Pregunta),
 * $cuestionarios (Cuestionario[]) y $jugadores (alias).
 */
?>
<!-- TODO: sin partida en marcha, la última (si ha terminado) y los cuestionarios con su botón Empezar (hx-post con hx-vals); con partida, su código, la pregunta actual (la correcta, al cerrarla) y los botones que sirven en su estado (Terminar, con hx-confirm) -->
    <!-- TODO: los jugadores que se han unido -->
