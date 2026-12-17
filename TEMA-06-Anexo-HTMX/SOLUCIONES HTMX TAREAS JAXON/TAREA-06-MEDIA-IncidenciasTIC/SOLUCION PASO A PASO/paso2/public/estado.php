<?php
/*
 * >>> PASO 2 de 6: capas y acceso sin Composer: config, arranque con autoload propio, Conexion, Usuario, Estado y Sesion; login con password_verify, logout por POST y la página protegida con los contadores <<<
 *
 * TAREA-06 MEDIA: Tablón de incidencias TIC del IES de Rodeira (resuelta con htmx, sin Jaxon)
 *  public/estado.php: lo que con Jaxon era Tablon::cambiarEstado(). Lo piden por POST el botón Empezar de una fila
 *  (hx-vals='{"id":1,"estado":"en_curso"}') y el formulario de la ventana (id, "resuelta" y el comentario).
 *  La respuesta correcta es la FILA NUEVA, que sustituye a la de la página (hx-swap="outerHTML"): cambian a la vez
 *  su contenido, su clase (el color) y sus botones. Fuera de banda van el mensaje y los contadores.
 *  Solo la coordinación TIC, solo al estado siguiente y, para resolver, con el comentario.
 */
// TODO: arranque: configuración, autoload, funciones y sesión

// TODO: 1) quién es (sin sesión, al login); 2) solo por POST; 3) el token CSRF; 4) solo la coordinación TIC

// TODO: 5) validar los datos: la incidencia existe y el estado pedido es el siguiente al que tiene (lista blanca del enum)

// TODO: 6) para resolver hace falta el comentario: si falta, 422 y el formulario de la ventana con el error (HX-Retarget: la ventana sigue abierta)

// TODO: 7) guardar: el UPDATE lleva el estado anterior en el WHERE (si otra persona la ha cambiado entretanto, no se toca)

// TODO: 8) responder: la fila nueva (sustituye a la de la página), el mensaje y los contadores fuera de banda y, si se ha resuelto, el evento que cierra la ventana
