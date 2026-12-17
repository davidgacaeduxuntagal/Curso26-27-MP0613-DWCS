<?php
/*
 * Prestamos\Paginacion: la página que pide el cliente (?page=2&per_page=5) y la respuesta de una colección:
 *   - cuerpo {"datos": [...], "paginacion": {...}};
 *   - X-Total-Count: cuántos elementos hay en total (con los filtros);
 *   - Link: enlaces a la primera, la anterior, la siguiente y la última página (RFC 8288), con los mismos filtros.
 */
declare(strict_types=1);

namespace Prestamos;

use Prestamos\Http\Respuesta;

// final class Paginacion: número de página y elementos por página (readonly)
final class Paginacion
{
    public function __construct(
        public readonly int $pagina,
        public readonly int $porPagina,
    ) {
    }

    // public static function desdeConsulta(array $consulta, Validador $validador): self -> page (desde 1; por defecto 1) y per_page (de 1 a 50; por defecto 10)
    public static function desdeConsulta(array $consulta, Validador $validador): self
    {
        $pagina = isset($consulta['page'])
            ? $validador->entero($consulta['page'], 'page', 1, 1000000, 'La página es un número entero desde 1')
            : 1;
        $porPagina = isset($consulta['per_page'])
            ? $validador->entero($consulta['per_page'], 'per_page', 1, POR_PAGINA_MAX,
                'Los elementos por página son un número entero de 1 a ' . POR_PAGINA_MAX)
            : POR_PAGINA;
        return new self($pagina ?? 1, $porPagina ?? POR_PAGINA);
    }

    // public function desde(): int -> cuántas filas hay que saltar (OFFSET)
    public function desde(): int
    {
        return ($this->pagina - 1) * $this->porPagina;
    }

    // public function respuesta(string $ruta, array $filtros, array $datos, int $total): Respuesta -> 200 con los datos, X-Total-Count y Link (los enlaces repiten los filtros válidos, nunca lo que escribió el cliente tal cual)
    public function respuesta(string $ruta, array $filtros, array $datos, int $total): Respuesta
    {
        $paginas = max(1, (int) ceil($total / $this->porPagina));
        $enlace = fn(int $pagina, string $rel): string =>
            '<' . $ruta . '?' . http_build_query(['page' => $pagina, 'per_page' => $this->porPagina] + $filtros)
            . '>; rel="' . $rel . '"';
        $enlaces = [$enlace(1, 'first')];
        if ($this->pagina > 1) {
            $enlaces[] = $enlace(min($this->pagina - 1, $paginas), 'prev');
        }
        if ($this->pagina < $paginas) {
            $enlaces[] = $enlace($this->pagina + 1, 'next');
        }
        $enlaces[] = $enlace($paginas, 'last');

        return Respuesta::json([
            'datos' => $datos,
            'paginacion' => ['pagina' => $this->pagina, 'por_pagina' => $this->porPagina, 'total' => $total, 'paginas' => $paginas],
        ], 200, ['X-Total-Count' => (string) $total, 'Link' => implode(', ', $enlaces)]);
    }
}
