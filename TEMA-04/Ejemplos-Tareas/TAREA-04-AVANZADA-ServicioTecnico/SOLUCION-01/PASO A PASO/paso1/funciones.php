<?php
/*
 * funciones.php — Funciones de ayuda: leer la entrada, validar, formatear y escapar
 *  No acceden a la base de datos ni escriben HTML.
 */
// TODO: incluir config.php

// TODO: e(mixed $texto): string -> htmlspecialchars para escribir cualquier dato en la página

// TODO: idValido(mixed $valor): int -> el id como entero >= 1, o 0 si no es válido (ningún id vale 0)

// TODO: redirigir(string $url): never -> header('Location: ...') y terminar

// TODO: euros(mixed $importe): string -> "79.90" se muestra "79,90 €"

// TODO: fecha(string $fechaSql): string -> "2026-11-20 19:00:00" se muestra "20/11/2026 19:00"

// TODO: entrada(array $origen, string $campo): string -> el campo de $_POST sin espacios sobrantes ('' si no llega o no es texto)

// TODO: validarAlta(array $origen): array -> AC2 y PL1: [datos limpios, errores]; errores es [campo => mensaje] ([] si todo es válido)

// TODO: leerImporte(mixed $valor): ?string -> "64", "64,5" o "64.50" como "64.00", "64.50" (con punto y dos decimales), o null si no es un importe

// TODO: leerPresupuesto(array $origen, array $catalogo): array -> AC4 y PL2: [presupuesto, errores]; presupuesto = diagnostico, mano_obra y piezas [id => cantidad]
