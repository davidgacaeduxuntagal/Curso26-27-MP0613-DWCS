<?php
/*
 * funciones.php — Funciones de ayuda: escapar, formatear, leer la entrada y validar
 *  No acceden a la base de datos: reciben datos y devuelven resultados, así que se depuran por separado.
 */

// TODO: incluir config.php (reglas de validación)

// TODO: e(mixed $texto): string -> htmlspecialchars para escribir cualquier dato en la página

// TODO: errorFatal(string $mensaje): never -> página mínima de error (sin detalles técnicos) y terminar

// TODO: estrellas(int $valoracion): string -> 3 se muestra ★★★☆☆

// TODO: textoVotos(int $votos): string -> "1 voto", "7 votos" (singular o plural)

// TODO: fechaCorta(string $fechaSql): string -> "2026-11-25 10:50:00" se muestra "25/11/2026 10:50"

// TODO: entrada(array $origen, string $campo): string -> el campo de $_POST o $_GET sin espacios sobrantes ('' si no llega o no es texto)

// TODO: idValido(mixed $valor): ?int -> el valor como entero >= 1, o null si no lo es ("abc", "-3", un array...)

// TODO: redirigir(string $url): never -> header('Location: ...') y terminar

// TODO: validarSugerencia(array $datos, array $departamentos): array -> [sugerencia con los tipos correctos, errores campo => mensaje]

// TODO: errorCampo(array $errores, string $campo): string -> el mensaje de error de un campo, listo para escribir debajo de él
