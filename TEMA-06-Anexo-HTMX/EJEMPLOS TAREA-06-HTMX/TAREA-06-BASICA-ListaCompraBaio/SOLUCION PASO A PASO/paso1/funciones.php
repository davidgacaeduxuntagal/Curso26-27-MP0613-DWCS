<?php
/*
 * funciones.php: las funciones de la lista de la compra (datos, validación, HTML y seguridad).
 * Solo funciones: no escribe nada.
 *
 * La lista la COMPARTEN el cocinero y los camareros (cada uno desde su móvil), así que no puede ir en la sesión
 * (cada navegador tiene la suya): se guarda en un fichero JSON del servidor, datos/lista.json:
 *     {"siguienteId": 6, "productos": [{"id": 1, "producto": "Pan de Cea", "cantidad": 4, "unidad": "unidades",
 *                                       "comprado": false}, ...]}
 * Mientras no existe (nadie ha cambiado nada todavía), la lista es la de datos/lista-inicial.json.
 */

// TODO: función e(string $texto): string -> el texto escapado para escribirlo en HTML (también en los fragmentos para htmx)

// ---------------------------------------------------------------------------------------------------------------
// Los datos: leer y guardar datos/lista.json
// ---------------------------------------------------------------------------------------------------------------

// TODO: función decodificarLista(string $json): ?array -> la lista del JSON, o null si está vacío o estropeado

// TODO: función listaInicial(): array -> la lista de datos/lista-inicial.json (o una vacía si no se puede leer)

// TODO: función leerLista(): array -> la lista del fichero (si todavía no existe, la inicial)
    // TODO: leer con un bloqueo compartido (LOCK_SH): si alguien está guardando, se espera a que termine

// TODO: función codificarLista(array $lista): string -> el JSON que se guarda (legible y con las tildes tal cual)

// TODO: funciones abrirLista(), leerAbierta(), guardarAbierta() y cerrarLista(): leer, cambiar y guardar con el MISMO bloqueo exclusivo

// ---------------------------------------------------------------------------------------------------------------
// La validación: todo lo que llega viene del cliente (como con Jaxon): tipos, longitudes, rangos y que exista
// ---------------------------------------------------------------------------------------------------------------

// TODO: función textoProducto(mixed $valor): string -> el nombre del producto sin espacios de sobra ('' si no es un texto válido)
    // TODO: validación completa: sin espacios repetidos dentro ("Queixo   de Arzúa" -> "Queixo de Arzúa")

// TODO: función numeroCantidad(mixed $valor): ?float -> la cantidad como número con 2 decimales como mucho (null si no es un número)
    // TODO: validación completa: admitir la coma decimal, que es la que escribimos ("1,5")

// TODO: función validarAlta(string $producto, ?float $cantidad, mixed $unidad): array -> los mensajes de error (vacío si todo está bien)

// TODO: función buscarProducto(array $lista, mixed $id): ?int -> la posición del producto con ese id (null si el id no vale o no existe)

// ---------------------------------------------------------------------------------------------------------------
// El HTML que se repite: la página (index.php) y las respuestas a htmx (acciones.php) usan las MISMAS funciones
// ---------------------------------------------------------------------------------------------------------------

// TODO: función formatearCantidad(int|float $cantidad): string -> la cantidad como la escribimos: 4, 1,5, 0,25

// TODO: función htmlFila(array $producto): string -> el <li> de un producto, con la plantilla parciales/fila.php

// TODO: función htmlContador(array $lista, bool $oob = false): string -> "Quedan N productos por comprar." (en las respuestas, con hx-swap-oob)

// TODO: función htmlErrores(array $errores, bool $oob = false): string -> la caja #errores con los mensajes (vacía si no hay)

// TODO: función responderErrores(array $errores, int $codigo): never -> responde 422 (o 400, 403) con la caja de errores para #errores y termina

// ---------------------------------------------------------------------------------------------------------------
// La seguridad: sesión y token CSRF
// ---------------------------------------------------------------------------------------------------------------

// TODO: función iniciarSesion(): void -> session_start() con la cookie HttpOnly (JavaScript no la lee) y SameSite=Lax

// TODO: función tokenCsrf(): string -> el token CSRF de la sesión (se crea la primera vez con random_bytes)

// TODO: función tokenValido(string $token): bool -> ¿es el token de la sesión? (hash_equals: compara sin dar pistas con el tiempo)
