<?php
/*
 * comun.php — Lo que necesitan todas las páginas: la sesión, el control de acceso por estado y las funciones de ayuda
 *  Todas las páginas empiezan con require 'comun.php'.
 */
// TODO: incluir config.php y automata.php

// TODO: la sesión: cookie de sesión httponly y samesite, session_start() y valores iniciales (estado ST0, paso 0)

// TODO: e(mixed $texto): string -> htmlspecialchars para escribir cualquier dato en la página

// TODO: estado(): int -> el estado del autómata, que está en la sesión

// TODO: irA(string $pagina): never -> header('Location: ...') y terminar

// TODO: preguntas(): array -> las preguntas del examen (preguntas.php se lee una sola vez)

// TODO: eventoInterno(): bool -> si hay un examen en marcha (ST1 o ST2) y se ha acabado el tiempo, genera el evento Tiempo; devuelve si lo ha generado

// TODO: exigirEstado(int $esperado): void -> control de acceso: cada página es la de UN estado; si la sesión está en otro, se redirige a su página

// TODO: leerNombre(mixed $valor): ?string -> PL1: el nombre sin espacios sobrantes si tiene de 3 a 40 letras; null si no

// TODO: leerOpcion(mixed $valor, int $opciones): int|null|false -> PL2: el número de la opción (0, 1...), null si se deja en blanco o false si no es válida

// TODO: nota(array $respuestas): float -> AC9: la nota sobre 10 (aciertos entre preguntas; las preguntas en blanco y los fallos no restan)

// TODO: cabecera(string $titulo): void -> principio de la página; muestra (y borra) el aviso flash que haya en la sesión
    // TODO: con un examen en marcha: los segundos que quedan

// TODO: pie(): void -> final de la página

// TODO: campoPaso(): void -> el campo oculto "paso" que llevan todos los formularios (para PL0)
