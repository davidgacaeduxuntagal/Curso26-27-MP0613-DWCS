<?php
/*
 * src/funciones.php: funciones para escribir HTML (las carga arranque.php).
 * Las usan las páginas al dibujarse Y los endpoints de htmx al responder: con htmx el servidor devuelve HTML, así
 * que el HTML de una fila, de los contadores o de un formulario se escribe en UN solo sitio, siempre escapado, y
 * la página y la respuesta salen iguales. Los ids que escriben (inc-7, contadores, mensaje, fNueva...) son los que
 * usan los atributos hx-target y hx-swap-oob.
 */

// TODO: función e(string $texto): string -> htmlspecialchars con ENT_QUOTES y UTF-8

// TODO: función htmlContadores(array $contadores, bool $fueraDeBanda = false): string -> los tres contadores, cada número en un <strong id="cont-abierta">

// TODO: función htmlMensaje(string $texto = '', bool $error = false, bool $fueraDeBanda = false): string -> el párrafo #mensaje (vacío, con un aviso o con un error)

// TODO: función htmlSinResultados(string $texto, bool $fueraDeBanda = false): string -> el párrafo #sinResultados de debajo de la tabla

// TODO: función fecha(string $fechaHora): string -> '2026-12-14 13:35:00' => '14/12/2026 13:35'

// TODO: función hxJson(array $valores): string -> JSON para un atributo hx-vals o hx-headers escrito entre comillas simples

// TODO: función filaIncidencia(array $incidencia, Usuario $usuario): string -> <tr id="inc-7" class="estado-abierta"> con sus celdas y sus botones, todo escapado
    // TODO: la coordinación: Empezar (hx-post a estado.php con el id y el estado en hx-vals; la respuesta es la fila nueva, que sustituye a esta: closest tr + outerHTML) o Resolver (hx-get a resolver.php: el formulario del comentario va a la ventana)
    // TODO: botón Borrar solo si este usuario puede borrarla: hx-delete con el id en la URL, hx-confirm (el confirm() del navegador) y hx-swap="delete" (la fila desaparece)

// TODO: función filaNuevaFueraDeBanda(array $incidencia, Usuario $usuario): string -> la fila nueva, para ponerla la primera de la tabla (afterbegin:#cuerpo) fuera de banda

// TODO: función formularioNueva(array $aulas, array $valores = [], array $errores = []): string -> el formulario de alta (fNueva) con lo escrito y el error de cada campo

// TODO: función formularioResolver(int $id, string $comentario = '', string $error = ''): string -> el formulario de la ventana para resolver (fResolver)
