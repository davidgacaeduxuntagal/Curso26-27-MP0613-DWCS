<?php
/*
 * public/pantalla.php: atiende las peticiones de htmx de la pantalla del alumno. Es lo que con Jaxon era la clase
 * registrada PantallaAlumno: responder (accion=responder con numero y opcion), estado (el sondeo) y salir. Como en
 * panel.php, en CADA petición: lista blanca de acciones, la sesión de un alumno cuyo jugador existe, el token CSRF
 * y los datos validados. Qué partida, qué pregunta y si todavía se puede responder lo decide el servidor.
 */
// TODO: arranque (sesión, clases y funciones)

// TODO: 1) solo POST de htmx y una acción de la lista blanca, con todos los campos de texto (si no, 400)

// TODO: 2) la sesión de un alumno y su jugador (sin ella: 403 y HX-Redirect a la portada con el aviso)

// TODO: 3) el token CSRF de la cabecera X-CSRF-Token (403 si no es el de la sesión)

// TODO: 4) Salir: dejar la partida (cerrar la sesión) y volver a la portada (HX-Redirect)

// TODO: 5) responder: validar el número y la opción; Jugador::responder() decide si se puede (abierta, esa pregunta, una sola vez)
    // TODO: el sondeo solo recibe lo que ha cambiado (204 si nada); si la partida ha terminado, 286: htmx deja de preguntar
