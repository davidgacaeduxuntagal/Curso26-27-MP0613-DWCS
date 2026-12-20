<?php
/*
 * >>> PASO 2 de 6: capas y acceso sin Composer: config, arranque con autoload propio, Conexion, Usuario, Estado y Sesion; login con password_verify, logout por POST y la página protegida con los contadores <<<
 *
 * TAREA-06 MEDIA: Tablón de incidencias TIC del IES de Rodeira (resuelta con htmx, sin Jaxon)
 *  public/resolver.php: el botón Resolver de una fila lo pide con GET resolver.php?id=2 (hx-get) y htmx mete la
 *  respuesta, el formulario del comentario (fResolver), dentro de la ventana (<div id="resolver"> del <dialog>).
 *  Con Jaxon, tablon.js abría la ventana y rellenaba el id sin preguntar al servidor; con htmx el formulario
 *  lo escribe el servidor (con el id dentro), así que comprueba lo mismo que estado.php antes de darlo.
 *  Solo lee: GET y sin token CSRF.
 */
// TODO: arranque: configuración, autoload, funciones y sesión

// TODO: 1) quién es (sin sesión, al login); 2) solo por GET; 3) solo la coordinación TIC

// TODO: 4) la incidencia debe existir y estar en curso (solo esas se resuelven)

// TODO: 5) responder: el formulario vacío para esta incidencia (al llegar a la ventana, su hx-on la abre)
