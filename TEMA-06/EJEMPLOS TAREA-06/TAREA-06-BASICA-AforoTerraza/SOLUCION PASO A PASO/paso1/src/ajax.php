<?php
/*
 * src/ajax.php: las funciones que el navegador llama por AJAX con Jaxon. Se registran en public/index.php con
 * Jaxon::CALLABLE_FUNCTION y, en JavaScript, se llaman jaxon_actualizar(), jaxon_entrarGrupo('Uxía', '4')...
 *
 * No devuelven nada (: void): escriben en la RESPUESTA de Jaxon de esta petición (jaxon()->getResponse()), una
 * lista de órdenes (assign, prepend, alert...) que Jaxon envía al navegador al terminar y que su JavaScript
 * ejecuta en la página. Todo lo que reciben viene del cliente (cualquiera puede llamarlas con otros valores desde
 * la consola del navegador): se valida aquí, aunque la página ya ponga límites.
 */

// TODO: función pintarEstado(Response $respuesta, array $estado): void -> añade las órdenes que ponen al día el panel

// TODO: función actualizar(): void -> lee el fichero y repinta el panel y el historial entero (lo que han hecho los demás camareros)

// TODO: función reiniciar(): void -> guarda el estado inicial (terraza vacía) y vacía el historial de la página

// TODO: función validarCamarero(mixed $camarero): ?string -> el nombre si es uno de CAMAREROS; si no, null

// TODO: función validarPersonas(mixed $personas): ?int -> un entero de 1 a MAX_GRUPO; si no, null

// TODO: función moverGrupo(string $tipo, mixed $camarero, mixed $personas): void -> entra ('entra') o sale ('sale') un grupo

// TODO: funciones entrarGrupo($camarero, $personas): void y salirGrupo($camarero, $personas): void: las que se registran (con valores por defecto: si falta un argumento, no hay error de PHP)
