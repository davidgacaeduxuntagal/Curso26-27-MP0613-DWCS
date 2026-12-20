<?php
/*
 * 01-primeros-pasos/hola.php
 * El hola mundo de Jaxon con htmx. Compara lo que viaja del servidor al navegador (F12 > Red > Respuesta):
 *   Jaxon 5 (hola-funcion.php):  {"jxn":{"commands":[{"name":"node.assign",
 *                                  "args":{"id":"div1","attr":"innerHTML","value":"\u00a1HOLA, MUNDO!"}}]}}
 *   htmx  (hola.php?mayusculas=1):  ¡HOLA, MUNDO!
 * Con Jaxon el PHP decide dónde va el texto (assign('div1', 'innerHTML', ...)); con htmx lo decide el HTML
 * (hx-target="#div1") y el PHP solo devuelve el contenido.
 */
declare(strict_types=1);

$mayusculas = ($_GET['mayusculas'] ?? '') === '1';
echo $mayusculas ? '¡HOLA, MUNDO!' : '¡Hola, mundo!';
