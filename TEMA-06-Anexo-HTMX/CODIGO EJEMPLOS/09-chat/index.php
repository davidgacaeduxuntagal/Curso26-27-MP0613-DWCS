<?php
/*
 * 09-chat/index.php
 * Un chat con htmx (el de los apuntes de Jaxon, sin escribir JavaScript): primero se elige un alias (se guarda
 * en la sesión) y después se ven los mensajes, que se actualizan solos con un sondeo cada 2 segundos.
 *
 *  Petición                         Respuesta
 *  POST alias.php   (alias)         el chat (o el formulario con el error) → #app
 *  GET  nuevos.php?desde=N          solo los mensajes con id > N + el campo #desde nuevo (OOB);
 *                                   204 si no hay nada nuevo; 286 si el chat está cerrado (para el sondeo)
 *  POST enviar.php  (texto)         204 + HX-Trigger: mensajeEnviado (el sondeo pide enseguida lo nuevo)
 *  POST estado.php  (abierto=0|1)   cierra / abre el chat
 *  POST salir.php                   olvida el alias (HX-Redirect: index.php)
 *
 * Con Jaxon (10-jaxon-chat/public/index.php) el navegador llamaba cada 2 s con setInterval a
 * jaxon_getLogDelChat() y la respuesta era una orden assign('cajaDeChat', 'innerHTML', ...) con TODO el chat.
 * Aquí no hay JavaScript propio (hx-trigger="every 2s") y cada respuesta trae solo los mensajes nuevos.
 *
 * Cómo probarlo: en la carpeta CODIGO EJEMPLOS, php -S localhost:8000
 * y abre http://localhost:8000/09-chat/  en DOS navegadores distintos (o uno normal y otro en privado: la
 * sesión va en una cookie) y escribe en uno.
 * F12 → Red: cada 2 s un GET nuevos.php?desde=N (casi siempre 204, sin cuerpo); al enviar, POST enviar.php
 * (204 con la cabecera HX-Trigger) seguido enseguida de un GET nuevos.php con los mensajes nuevos.
 * El servidor necesita permiso de escritura en datos/ (ahí se crea chat.json a partir de chat-inicial.json).
 */
declare(strict_types=1);

require __DIR__ . '/funciones.php';
require __DIR__ . '/vistas.php';

$alias = aliasActual();
$contenido = $alias === null ? vistaAlias() : vistaChat($alias, leerChat());
echo vistaPagina($contenido);
