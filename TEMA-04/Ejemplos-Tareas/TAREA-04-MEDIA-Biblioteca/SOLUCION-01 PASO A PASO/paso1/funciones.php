<?php
/*
 * funciones.php — Funciones de ayuda: leer la entrada, validar, formatear y escapar
 *  No acceden a la base de datos ni escriben HTML: se pueden probar y depurar por separado.
 */
// TODO: incluir config.php (constantes de validación)

// TODO: e(mixed $texto): string -> htmlspecialchars para escribir cualquier dato en la página

// TODO: idValido(mixed $valor): ?int -> el id como entero >= 1, o null si no es válido

// TODO: redirigir(string $url): never -> header('Location: ...') y terminar

// TODO: isbnConGuiones(string $isbn): string -> "9788497593120" se muestra "978-84-9759-312-0"

// TODO: fecha(string $fechaSql): string -> "2025-10-03" se muestra "03/10/2025"

// TODO: entrada(array $origen, string $campo): string -> el campo de $_GET o $_POST sin espacios sobrantes ('' si no llega o no es texto)

// TODO: mensaje(string $clave): ?string -> el texto del mensaje después de redirigir, SOLO de una lista fija

// TODO: isbnValido(string $isbn): bool -> 13 dígitos y dígito de control correcto (pesos 1 y 3 alternos)

// TODO: validarLibro(array $datos, array $generos): array -> [libro con los tipos correctos, errores campo => mensaje]

// TODO: comprobarEjemplares(?array $actual, int $nuevos): ?string -> no puede haber menos ejemplares que prestados

// TODO: erroresBd(PDOException $e): array -> ISBN repetido (error 1062 de MySQL) en su campo; cualquier otro, error general

// TODO: validarLector(string $lector): array -> [nombre, error o null]: de 3 a 80 letras, espacios, apóstrofos o guiones
