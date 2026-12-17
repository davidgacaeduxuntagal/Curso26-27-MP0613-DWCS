<?php
/*
 * 11-eventos-cabeceras/index.php
 * El servidor "manda" en el navegador: una cesta de la tienda (BD "proyecto", la cesta en la sesión) en la que
 * las respuestas del servidor llevan cabeceras HX-* que le dicen a htmx qué hacer.
 *
 *  Petición                       Respuesta                                     Qué se ve
 *  POST anadir.php (id)           204 + HX-Trigger: {"carritoCambiado":…,       el contador y la cesta se
 *                                 "aviso": {"texto": "Añadido: …"}}             recargan solos; aviso abajo
 *                                 sin stock: 200 + HX-Retarget: #error-cesta    el error, en la cesta
 *                                 + HX-Reswap: innerHTML
 *  DELETE quitar.php?id=N         204 + HX-Trigger: carritoCambiado (sin JSON)  la cesta se recarga
 *  POST cupon.php (codigo)        204 + HX-Trigger / 422 con el error           (el 422 se ve gracias a
 *                                                                               htmx:beforeSwap en eventos.js)
 *  POST pedido.php                HX-Location: {"path": "confirmacion.php",     #principal muestra el pedido y
 *                                 "target": "#principal"}                       cambia la URL
 *  POST vaciar.php                HX-Refresh: true                              la página se recarga entera
 *  GET detalle.php?id=N           el detalle → #detalle                         se abre el <dialog>
 *  GET fallo.php                  500                                           aviso de htmx:responseError
 *
 * Con Jaxon, el servidor también "mandaba": $respuesta->assign(...), ->alert(...), ->redirect(...),
 * ->call('funcionJs', $datos). Con htmx, el servidor devuelve HTML y, si hace falta algo más, lo pide con
 * cabeceras: HX-Trigger (≈ call: lanza un evento con datos), HX-Redirect (≈ redirect), HX-Retarget...
 *
 * Cómo probarlo: en la carpeta CODIGO EJEMPLOS, php -S localhost:8000
 * y abre http://localhost:8000/11-eventos-cabeceras/
 * F12 → Red: pulsa "Añadir" y mira la respuesta (204, sin cuerpo) y sus cabeceras HX-Trigger; justo después
 * salen dos GET (contador.php y cesta.php) lanzados por el evento. F12 → Consola: los mensajes de htmx:afterSwap.
 * Este ejemplo necesita JavaScript (trata justamente del lado JavaScript de htmx).
 */
declare(strict_types=1);

require __DIR__ . '/funciones.php';
require __DIR__ . '/vistas.php';

try {
    $productos = productosTienda();
} catch (PDOException $ex) {
    error_log('index.php: ' . $ex->getMessage());
    http_response_code(500);
    exit('No se puede conectar con la base de datos.');
}
echo vistaPagina(vistaProductos($productos));
