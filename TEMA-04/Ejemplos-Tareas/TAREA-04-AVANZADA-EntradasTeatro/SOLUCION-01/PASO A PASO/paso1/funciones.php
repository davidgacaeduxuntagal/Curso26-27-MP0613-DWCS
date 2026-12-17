<?php
/*
 * funciones.php — Funciones de ayuda: leer la entrada, validar, formatear y escapar
 *  No acceden a la base de datos (salvo compraDeLocalizador(), que usa bd.php).
 */
// TODO: incluir config.php

// TODO: e(mixed $texto): string -> htmlspecialchars para escribir cualquier dato en la página

// TODO: errorFatal(string $titulo, string $detalle): never -> página mínima de error y terminar (p. ej., sin conexión)

// TODO: euros(mixed $importe): string -> "6.50" se muestra "6,50 €"

// TODO: fecha(string $fechaSql): string -> "2026-11-20 19:00:00" se muestra "20/11/2026 a las 19:00"

// TODO: entrada(array $origen, string $campo): string -> el campo de $_POST sin espacios sobrantes ('' si no llega o no es texto)

// TODO: idValido(mixed $valor): int -> el id como entero >= 1, o 0 si no es válido (ningún id vale 0)

// TODO: leerButacas(mixed $valores): ?array -> PL3: de 1 a MAX_ENTRADAS butacas "fila-butaca" de la sala, sin repetir (ordenadas), o null

// TODO: textoButacas(array $butacas): string -> ["2-3", "2-4"] se muestra "fila 2, butaca 3 · fila 2, butaca 4"

// TODO: validarComprador(string $nombre, string $email): array -> PL5: [campo => mensaje] ([] si todo es válido)

// TODO: localizador(int $id): string -> "17-A3F29C": el id de la compra y una firma (hash_hmac) que solo sabe calcular el servidor

// TODO: compraDeLocalizador(string $localizador, string $email): ?array -> PL7: la compra si el localizador es auténtico y el correo coincide, o null
