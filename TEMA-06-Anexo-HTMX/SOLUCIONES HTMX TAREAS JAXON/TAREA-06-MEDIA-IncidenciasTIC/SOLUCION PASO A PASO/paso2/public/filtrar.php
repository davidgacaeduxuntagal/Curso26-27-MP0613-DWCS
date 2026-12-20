<?php
/*
 * >>> PASO 2 de 6: capas y acceso sin Composer: config, arranque con autoload propio, Conexion, Usuario, Estado y Sesion; login con password_verify, logout por POST y la página protegida con los contadores <<<
 *
 * TAREA-06 MEDIA: Tablón de incidencias TIC del IES de Rodeira (resuelta con htmx, sin Jaxon)
 *  public/filtrar.php: lo que con Jaxon era Tablon::filtrar(). El formulario fFiltro lo pide con
 *  GET filtrar.php?aula=3&estado=&texto=pc (hx-get) y htmx mete la respuesta en <tbody id="cuerpo"> (hx-target).
 *  Responde un FRAGMENTO de HTML: las filas, más el aviso de debajo de la tabla y el #mensaje vacío fuera de banda.
 *  Solo lee: GET y sin token CSRF (no cambia nada). Ábrelo en el navegador: filtrar.php?aula=3
 */
// TODO: arranque: configuración, autoload, funciones y sesión

// TODO: 1) quién es: sin sesión, al login (HX-Redirect); 2) solo por GET

// TODO: 3) validar el filtro: todo textos; el aula, una de la tabla; el estado, de la lista blanca del enum; el texto, como mucho 50 caracteres

// TODO: 4) responder: las filas (van a #cuerpo) y, fuera de banda, el aviso de debajo de la tabla y el #mensaje vacío
