<?php
/*
 * >>> PASO 1 de 4: descomposición del problema (solo TODOs y el esqueleto HTML, sin código PHP) <<<
 *
 * acciones.php: atiende las peticiones que hace htmx desde index.php y responde con FRAGMENTOS de HTML (nunca con
 * la página entera); htmx los mete donde dice el elemento que ha hecho la petición (hx-target + hx-swap):
 *
 *   POST   acciones.php?accion=anadir            (producto, cantidad, unidad)  -> la fila nueva (<li>)
 *   POST   acciones.php?accion=comprar           (id, de hx-vals)              -> la fila, ya tachada
 *   DELETE acciones.php?accion=borrar&id=N       (id, de hx-vals, en la URL)   -> nada: la fila desaparece
 *   POST   acciones.php?accion=quitar-comprados                                -> todas las filas que quedan
 *
 * Cada respuesta correcta trae además, fuera de banda (hx-swap-oob), el contador y la caja de errores vacía.
 * Si algo no vale: 422 con los mensajes (400 si la petición no es ninguna de esas; 403 sin el token CSRF).
 */

// TODO: seguridad: el token CSRF de la sesión tiene que llegar en la cabecera X-CSRF-Token (hx-headers del <body>); si no, 403

// TODO: ¿qué se pide? el método HTTP (POST o DELETE) y la acción de la URL (?accion=...)

// TODO: leer la lista con el fichero abierto y bloqueado en exclusiva HASTA GUARDARLA (si dos pulsan a la vez, el segundo espera)

// TODO: hacer la acción (cada una prepara su fragmento o sus errores)
    // TODO: añadir: validar los tres campos y añadir el producto al final; el fragmento es su fila
    // TODO: comprar: buscar el id (llega por POST, de hx-vals) y marcarlo; el fragmento es la fila, ya tachada
    // TODO: borrar: con DELETE, htmx manda los parámetros en la URL ($_GET); el fragmento se queda vacío y la fila desaparece
    // TODO: quitar los comprados: quedarse con los que faltan por comprar; el fragmento son todas sus filas

// TODO: si algo no vale, responder con el código de error sin guardar nada
    // TODO: los mensajes van a #errores (HX-Retarget); htmx los enseña porque responseHandling intercambia los 422

// TODO: guardar la lista en el fichero (que sigue bloqueado desde que se leyó) y soltarlo

// TODO: responder: el fragmento (va al hx-target) y, fuera de banda (hx-swap-oob), el contador y la caja de errores vacía
