<?php
/*
 * >>> PASO 3 de 6: el listado y el filtro con htmx: filaIncidencia (HTML escapado), filtrar.php con hx-get, hx-target e hx-include; sesión comprobada (HX-Redirect), lista blanca y avisos con 422 + HX-Retarget (responseHandling) <<<
 *
 * TAREA-06 MEDIA: Tablón de incidencias TIC del IES de Rodeira (resuelta con htmx, sin Jaxon)
 *  public/crear.php: lo que con Jaxon era Tablon::crear(). El formulario fNueva se envía con POST (hx-post) y la
 *  respuesta sustituye al formulario entero (hx-target="this", hx-swap="outerHTML"):
 *   - con errores: 422 y el mismo formulario con lo escrito y el error junto a cada campo;
 *   - si todo está bien: 200, el formulario vacío y, fuera de banda, la fila nueva (la primera de la tabla), el
 *     mensaje y los contadores.
 *  Cambia datos: solo por POST y con el token CSRF (cabecera X-CSRF-Token, que htmx añade por hx-headers).
 */
// TODO: arranque: configuración, autoload, funciones y sesión

// TODO: 1) quién es (sin sesión, al login); 2) solo por POST; 3) el token CSRF

// TODO: 4) leer y validar los campos en el servidor (aunque el navegador ya valide con required y maxlength)

// TODO: 5) con errores: 422 y el formulario con lo escrito y cada error en el <span> de su campo (y el #mensaje vacío)

// TODO: 6) guardar y responder: el formulario vacío y, fuera de banda, la fila nueva arriba, el aviso de la tabla, el mensaje y los contadores
