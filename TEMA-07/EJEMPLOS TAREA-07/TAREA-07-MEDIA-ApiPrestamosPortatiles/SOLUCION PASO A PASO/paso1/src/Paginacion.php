<?php
/*
 * Prestamos\Paginacion: la página que pide el cliente (?page=2&per_page=5) y la respuesta de una colección:
 *   - cuerpo {"datos": [...], "paginacion": {...}};
 *   - X-Total-Count: cuántos elementos hay en total (con los filtros);
 *   - Link: enlaces a la primera, la anterior, la siguiente y la última página (RFC 8288), con los mismos filtros.
 */

// TODO: final class Paginacion: número de página y elementos por página (readonly)
    // TODO: public static function desdeConsulta(array $consulta, Validador $validador): self -> page (desde 1; por defecto 1) y per_page (de 1 a 50; por defecto 10)
    // TODO: public function desde(): int -> cuántas filas hay que saltar (OFFSET)
    // TODO: public function respuesta(string $ruta, array $filtros, array $datos, int $total): Respuesta -> 200 con los datos, X-Total-Count y Link (los enlaces repiten los filtros válidos, nunca lo que escribió el cliente tal cual)
