<?php
/*
 * Producto.php (e06-src)
 *  Un producto de la tienda: los datos de una fila de la tabla "productos" como objeto. Es inmutable
 *  (readonly): para "cambiarlo" se crea otro con conId() o con new.
 */

final class Producto
{
    public function __construct(
        public readonly ?int $id,                // null mientras no se ha guardado
        public readonly string $nombre,
        public readonly string $nombreCorto,
        public readonly ?string $descripcion,
        public readonly string $pvp,             // DECIMAL: string para no perder precisión ("270.00")
        public readonly string $familia,
    ) {
    }

    /** Crea el objeto a partir de una fila de la tabla (los nombres de las columnas no coinciden con los de las propiedades). */
    public static function desdeFila(array $fila): self
    {
        return new self(
            (int) $fila['id'],
            $fila['nombre'],
            $fila['nombre_corto'],
            $fila['descripcion'],
            $fila['pvp'],
            $fila['familia'],
        );
    }

    /** El mismo producto con el id que le ha dado la base de datos. */
    public function conId(int $id): self
    {
        return new self($id, $this->nombre, $this->nombreCorto, $this->descripcion, $this->pvp, $this->familia);
    }

    /** Precio para mostrar: "1.234,50 €". */
    public function precioFormateado(): string
    {
        return number_format((float) $this->pvp, 2, ',', '.') . ' €';
    }
}
