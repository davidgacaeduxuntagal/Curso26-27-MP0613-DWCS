<?php
/*
 * >>> PASO 2 de 4: reglas en config.php, formulario pegajoso con atributos HTML5 y validación en el servidor <<<
 *
 * comprobar.php: no devuelve una página sino datos en JSON, para que inscripcion.js los pida con fetch() mientras
 * se rellena el formulario. Pruébalo escribiendo la URL en el navegador:
 *   comprobar.php?turno=jueves                    {"turno":"jueves","plazas":3,"libres":2}
 *   comprobar.php?correo=uxia.rial@example.com    {"inscrito":true}
 *   comprobar.php?turno=lunes&correo=...          las dos cosas a la vez
 * Si falta todo o algo no es válido: código 400 y {"error": "..."}. No cambia nada: solo consulta.
 */
// TODO: tipos estrictos, ficheros comunes y cabecera: lo que se envía es JSON en UTF-8, no HTML

// TODO: función auxiliar responder(código, datos): never -> código de estado HTTP, los datos en JSON y terminar

// TODO: validar los parámetros de la URL: al menos uno, y el que llegue tiene que ser válido (aunque lo envíe nuestro JavaScript)

// TODO: consultar el fichero de inscripciones (si está roto: código 500, sin detalles técnicos)

// TODO: responder con lo que se ha preguntado: plazas del turno y/o si el correo ya está inscrito
