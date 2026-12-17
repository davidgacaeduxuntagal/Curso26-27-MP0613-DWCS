<?php
/*
 * Polideportivo\Repositorio\PistaRepositorio: todo el SQL de la tabla pistas. Devuelve objetos Pista.
 */
declare(strict_types=1);

namespace Polideportivo\Repositorio;

use Polideportivo\Conexion;
use Polideportivo\Modelo\Pista;

// final class PistaRepositorio extends Conexion
final class PistaRepositorio extends Conexion
{
    // public static function todas(): array -> todas las pistas (objetos Pista) indexadas por su id
    public static function todas(): array
    {
        $pistas = [];
        // sin datos del usuario en el SQL: basta con query()
        foreach (self::pdo()->query('SELECT id, nombre, deporte, precio_hora FROM pistas ORDER BY id') as $fila) {
            $pistas[(int) $fila['id']] = Pista::desdeFila($fila);
        }
        return $pistas;
    }

    // public static function buscar(int $id): ?Pista -> la pista con ese id o null si no existe
    public static function buscar(int $id): ?Pista
    {
        $consulta = self::pdo()->prepare('SELECT id, nombre, deporte, precio_hora FROM pistas WHERE id = ?');
        $consulta->execute([$id]);
        $fila = $consulta->fetch();
        return $fila === false ? null : Pista::desdeFila($fila);
    }
}
