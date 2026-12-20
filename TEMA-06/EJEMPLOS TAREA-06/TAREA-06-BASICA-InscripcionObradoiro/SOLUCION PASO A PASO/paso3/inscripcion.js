/*
 * >>> PASO 3 de 4: fichero JSON (leer, comprobar plazas y correo repetido, guardar con LOCK_EX), PRG con mensaje flash, lista de inscritos y comprobar.php (responde JSON) <<<
 *
 * inscripcion.js: ayuda a rellenar el formulario de inscripción.
 *  - Repite en el navegador la validación del servidor con las MISMAS reglas: llegan de config.php en la constante
 *    REGLAS (json_encode en index.php). Los mensajes se ponen con setCustomValidity().
 *  - Pregunta a comprobar.php (fetch, AJAX) si el correo ya está inscrito y cuántas plazas quedan en el turno.
 *  - No sustituye a la validación del servidor: se puede desactivar o saltar (F12, curl...).
 */
'use strict';

// TODO: reglas que llegan de PHP en la constante REGLAS y elementos de la página que se usan

// TODO: lo último que ha dicho el servidor sobre el correo y sobre el turno elegidos

// TODO: función validarNombre(): la misma regla que el servidor (sin espacios de más, entre nombreMin y nombreMax caracteres)

// TODO: función validarCorreo(): el formato lo comprueban type="email" y pattern; aquí, si ya está inscrito

// TODO: función validarTurno(): ¿el turno admite el curso elegido? ¿quedan plazas? (reglas que HTML5 no sabe expresar)

// TODO: función asíncrona comprobarEnServidor(): fetch a comprobar.php con el turno y el correo (si su formato es válido)

// TODO: eventos: validar mientras se escribe ('input') y preguntar al servidor al cambiar el correo o el turno ('change')

// TODO: al cargar la página (puede venir rellena tras un error del servidor): validar y preguntar al servidor
