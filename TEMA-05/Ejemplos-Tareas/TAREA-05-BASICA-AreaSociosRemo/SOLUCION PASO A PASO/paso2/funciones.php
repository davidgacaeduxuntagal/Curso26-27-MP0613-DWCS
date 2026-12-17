<?php
/*
 * >>> PASO 2 de 4: usuarios con sus hashes, configuración, funciones auxiliares, sesión con opciones seguras y formulario de acceso con validación de vacíos <<<
 *
 * TAREA-05 BÁSICA: Área de socios del Club de Remo de Rodeira
 *  - funciones.php: funciones auxiliares y de seguridad que usan todas las páginas.
 *    En la sesión se guardan: 'usuario' (usuario, nombre y rol), 'ultima_actividad' (time()) y 'intentos'.
 */
declare(strict_types=1);

// función auxiliar e(): escapar el texto para escribirlo en el HTML
function e(string $texto): string
{
    return htmlspecialchars($texto, ENT_QUOTES, 'UTF-8');
}

// función auxiliar campo(): valor de un campo de $_POST como texto ('' si falta o no es texto)
function campo(string $nombre): string
{
    $valor = $_POST[$nombre] ?? '';
    return is_string($valor) ? $valor : '';      // usuario[]=x llega como array: se trata como vacío
}

// función auxiliar redirigir(): enviar la cabecera Location y terminar el script
function redirigir(string $url): never
{
    header("Location: $url");
    exit;                                         // sin exit, el resto de la página se ejecutaría igualmente
}

// TODO: función autenticar(): datos del socio si el usuario y la contraseña son correctos, o null

// TODO: función exigirLogin(): array -> datos del socio de la sesión; si no ha entrado, a login.php
    // TODO: caducidad por inactividad: si han pasado más de INACTIVIDAD segundos, cerrar y avisar en login.php

// TODO: función exigirRol(string $rol): array -> como exigirLogin(), pero con otro rol responde 403

// TODO: función cerrarSesion(): vaciar $_SESSION, borrar la cookie de sesión y destruir la sesión
