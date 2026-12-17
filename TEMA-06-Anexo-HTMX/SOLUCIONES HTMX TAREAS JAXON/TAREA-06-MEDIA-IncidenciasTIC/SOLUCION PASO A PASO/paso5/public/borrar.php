<?php
/*
 * >>> PASO 5 de 6: cambio de estado solo para la coordinación TIC: Empezar con hx-vals y la fila sustituida (outerHTML), Resolver con la ventana <dialog> (hx-on), HX-Retarget para el error del comentario y HX-Trigger para cerrarla <<<
 *
 * TAREA-06 MEDIA: Tablón de incidencias TIC del IES de Rodeira (resuelta con htmx, sin Jaxon)
 *  public/borrar.php: lo que con Jaxon era Tablon::borrar(). El botón Borrar de una fila pide, después del
 *  confirm() de hx-confirm, DELETE borrar.php?id=5 (hx-delete: en htmx 2 los parámetros de un DELETE van en la
 *  URL, así que el id está en $_GET). Con hx-swap="delete" htmx quita la fila de la página; la respuesta solo
 *  trae, fuera de banda, el mensaje y los contadores.
 *  Puede borrar quien la creó mientras está abierta, y la coordinación TIC cualquiera.
 */
// TODO: arranque: configuración, autoload, funciones y sesión

// TODO: 1) quién es (sin sesión, al login); 2) solo por DELETE; 3) el token CSRF

// TODO: 4) la incidencia debe existir y este usuario poder borrarla (si no: el aviso, y la fila se queda)

// TODO: 5) borrar: el DELETE del profesorado repite la regla en el WHERE (segunda barrera)

// TODO: 6) responder: la fila la quita htmx (hx-swap="delete"); aquí solo el mensaje y los contadores fuera de banda
