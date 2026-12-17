<?php
/*
 * comun.php — Lo que necesitan todas las páginas: la sesión, el control de acceso por estado y las funciones de ayuda
 *  Todas las páginas empiezan con require 'comun.php'.
 */
// TODO: incluir config.php y automata.php

// TODO: la sesión: cookie de sesión httponly y samesite, session_start() y valores iniciales (estado ST0, 0 fallos)

// TODO: e(mixed $texto): string -> htmlspecialchars para escribir cualquier dato en la página

// TODO: estado(): int -> el estado del autómata, que está en la sesión

// TODO: irA(string $pagina): never -> header('Location: ...') y terminar

// TODO: usuarios(): array -> los usuarios de usuarios.php (se lee una sola vez)

// TODO: entrada(array $origen, string $campo): string -> el campo de $_POST sin espacios sobrantes ('' si no llega o no es texto)

// TODO: eventoInterno(): void -> genera los eventos internos que produce el paso del tiempo: FinBloqueo (ST3) e Inactividad (ST2); si sigue dentro, anota la hora de esta petición

// TODO: exigirEstado(int ...$validos): void -> control de acceso: cada página es la de uno o varios estados; si la sesión está en otro, se redirige a su página

// TODO: usuarioActual(): array -> la ficha (nombre y rol) del usuario que está dentro

// TODO: cabecera(string $titulo, int $refresco): void -> principio de la página; muestra (y borra) el aviso flash; con $refresco > 0 la página se recarga sola a los tantos segundos

// TODO: pie(): void -> final de la página
