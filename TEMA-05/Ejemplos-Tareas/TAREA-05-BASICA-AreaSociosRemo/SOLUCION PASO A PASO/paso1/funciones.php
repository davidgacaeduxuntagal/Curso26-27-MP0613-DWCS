<?php
/*
 * >>> PASO 1 de 4: descomposición del problema (solo TODOs, sin código PHP) <<<
 *
 * TAREA-05 BÁSICA: Área de socios del Club de Remo de Rodeira
 *  - funciones.php: funciones auxiliares y de seguridad que usan todas las páginas.
 *    En la sesión se guardan: 'usuario' (usuario, nombre y rol), 'ultima_actividad' (time()) y 'intentos'.
 */

// TODO: función auxiliar e(): escapar el texto para escribirlo en el HTML

// TODO: función auxiliar campo(): valor de un campo de $_POST como texto ('' si falta o no es texto)

// TODO: función auxiliar redirigir(): enviar la cabecera Location y terminar el script

// TODO: función autenticar(): datos del socio si el usuario y la contraseña son correctos, o null

// TODO: función exigirLogin(): array -> datos del socio de la sesión; si no ha entrado, a login.php
    // TODO: caducidad por inactividad: si han pasado más de INACTIVIDAD segundos, cerrar y avisar en login.php

// TODO: función exigirRol(string $rol): array -> como exigirLogin(), pero con otro rol responde 403

// TODO: función cerrarSesion(): vaciar $_SESSION, borrar la cookie de sesión y destruir la sesión
