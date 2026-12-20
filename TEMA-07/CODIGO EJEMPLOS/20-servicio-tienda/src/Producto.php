<?php
/*
 * src/Producto.php — Un producto de la tienda y las consultas sobre la tabla productos.
 *
 * Las propiedades públicas con su comentario @var (en varias líneas: php2wsdl no entiende el formato de una sola
 * línea) son las que php2wsdl pone en el tipo complejo del WSDL y las que viajan en los mensajes SOAP.
 */
declare(strict_types=1);

namespace Clases;

class Producto
{
    /**
     * @var int
     */
    public int $id = 0;

    /**
     * @var string
     */
    public string $nombre_corto = '';

    /**
     * @var string
     */
    public string $nombre = '';

    /**
     * @var float
     */
    public float $pvp = 0.0;

    /**
     * @var string
     */
    public string $familia = '';

    /** Crea un Producto a partir de una fila de la tabla. */
    private static function desdeFila(array $fila): self
    {
        $producto = new self();
        $producto->id = (int) $fila['id'];
        $producto->nombre_corto = $fila['nombre_corto'];
        $producto->nombre = $fila['nombre'];
        $producto->pvp = (float) $fila['pvp'];
        $producto->familia = $fila['familia'];
        return $producto;
    }

    public static function buscar(int $id): ?self
    {
        $consulta = Conexion::get()->prepare('SELECT id, nombre_corto, nombre, pvp, familia FROM productos WHERE id = :id');
        $consulta->execute([':id' => $id]);
        $fila = $consulta->fetch();
        return $fila === false ? null : self::desdeFila($fila);
    }

    /** @return Producto[] los productos de una familia, por nombre */
    public static function deFamilia(string $familia): array
    {
        $consulta = Conexion::get()->prepare(
            'SELECT id, nombre_corto, nombre, pvp, familia FROM productos WHERE familia = :familia ORDER BY nombre');
        $consulta->execute([':familia' => $familia]);
        return array_map(self::desdeFila(...), $consulta->fetchAll());
    }
}
