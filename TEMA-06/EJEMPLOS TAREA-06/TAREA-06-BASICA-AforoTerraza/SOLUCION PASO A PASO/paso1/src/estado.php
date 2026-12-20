<?php
/*
 * src/estado.php: el estado de la terraza y el HTML que se repite en la página y en las respuestas de Jaxon.
 * Solo funciones: no escribe nada.
 *
 * El estado es COMPARTIDO por todos los camareros (cada uno con su móvil), así que no puede ir en la sesión
 * (cada navegador tiene la suya): se guarda en un fichero JSON en el servidor, datos/terraza.json:
 *     {"ocupacion": 16, "movimientos": [{"hora": "21:35", "camarero": "Uxía", "tipo": "entra",
 *                                        "personas": 4, "ocupacion": 16}, ...]}
 * (los movimientos, del más reciente al más antiguo; como mucho MAX_MOVIMIENTOS).
 */

// TODO: función e(string $texto): string -> el texto escapado para escribirlo en HTML

// TODO: función estadoInicial(): array -> la terraza vacía y sin movimientos

// TODO: función decodificarEstado(string $json): array -> el estado del JSON, o el inicial si está vacío o estropeado

// TODO: función leerEstado(): array -> lee el fichero con un bloqueo compartido (LOCK_SH): espera si alguien lo está escribiendo

// TODO: función codificarEstado(array $estado): string -> el JSON que se guarda en el fichero

// TODO: función guardarEstado(array $estado): void -> escribe el fichero entero con un bloqueo exclusivo (LOCK_EX)

// TODO: funciones abrirParaCambiar(), leerAbierto(), guardarAbierto() y cerrar(): leer, cambiar y guardar con el MISMO bloqueo

// TODO: función porcentaje(int $ocupacion): int -> el % del aforo ocupado, redondeado

// TODO: función semaforo(int $ocupacion): string -> 'verde', 'ambar' o 'rojo' (el nombre de la clase CSS)

// TODO: función htmlMovimiento(array $movimiento): string -> el <li> de un movimiento, con los textos escapados

// TODO: función htmlHistorial(array $movimientos): string -> los <li> de todos los movimientos (sin espacios entre ellos)
