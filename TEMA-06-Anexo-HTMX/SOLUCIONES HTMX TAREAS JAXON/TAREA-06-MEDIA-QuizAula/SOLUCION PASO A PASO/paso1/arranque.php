<?php
/*
 * arranque.php: lo incluyen todas las páginas de public/ y los dos puntos de entrada de htmx (panel.php y
 * pantalla.php). Carga la configuración y las clases (un autoload propio: sin Jaxon no hace falta Composer), inicia
 * la sesión y define las funciones comunes. No escribe nada: después se envían cabeceras (HX-Redirect, Location...).
 */
// TODO: cargar config.php y registrar el autoload de nuestras clases: QuizAula\Modelo\Partida -> src/Modelo/Partida.php

// TODO: zona horaria e iniciar la sesión con opciones seguras (Sesion::iniciar)

// TODO: los avisos que una página puede enseñar al llegar con ?aviso=clave (lista blanca: en la URL nunca va el texto)

// TODO: función e(): escapar un texto para HTML (también en los fragmentos que se devuelven a htmx)

// TODO: función esPeticionHtmx(): ¿la ha hecho htmx (cabecera HX-Request) y no es una restauración del historial?

// TODO: función campo(): un campo de texto del POST ('' si no llega o no es texto: campo[]=... llega como array)

// TODO: función avisoDeLaUrl(): el texto del aviso de ?aviso=clave ('' si no hay o no es una clave de AVISOS)

// TODO: función fragmento(): el HTML de una vista de vistas/ con sus datos (para la página y para las respuestas a htmx)

// TODO: función irA(): ir a otra página. Con htmx, la cabecera HX-Redirect (un Location lo seguiría la propia petición de htmx y la página nueva acabaría DENTRO de la actual); sin htmx, Location

// TODO: función terminar(): responder con un código de error y un mensaje en texto plano, sin datos técnicos

// TODO: función accionPedida(): la acción del POST si está en la lista blanca y todos los campos son textos; si no, 400 (lo que con Jaxon era un método que no existe o unos argumentos que no son una lista)
        // TODO: las firmas del sondeo son el único campo que llega como array (firmas[partida]=...)

// TODO: función echarFuera(): sin la sesión que hace falta, 403 y HX-Redirect a la página de entrada con su aviso (con Jaxon: alert + redirect)

// TODO: función exigirToken(): el token CSRF de la cabecera X-CSRF-Token (la pone hx-headers en <body>) debe ser el de la sesión; si no, 403 y HX-Refresh (la página se recarga y coge el token bueno)

// TODO: función firmasRecibidas(): las firmas (md5) del HTML que el navegador tiene en cada bloque: firmas[partida]=... (solo textos)
