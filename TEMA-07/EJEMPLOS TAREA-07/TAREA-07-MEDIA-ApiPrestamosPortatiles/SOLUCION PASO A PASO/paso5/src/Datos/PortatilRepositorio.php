<?php
/*
 * Prestamos\Datos\PortatilRepositorio: todo el SQL de la tabla portatiles. Devuelve arrays con las claves que
 * ve el cliente de la API (id, codigo, carro, modelo, estado).
 */
declare(strict_types=1);

namespace Prestamos\Datos;

use PDO;

// final class PortatilRepositorio: recibe la conexión PDO en el constructor
final class PortatilRepositorio
{
    // const ESTADOS: los estados posibles de un portátil (lista blanca del filtro)
    public const ESTADOS = ['disponible', 'averiado', 'retirado'];

    private const COLUMNAS = 'SELECT id, codigo, carro, modelo, estado FROM portatiles';

    public function __construct(private readonly PDO $bd)
    {
    }

    // public function buscar(array $filtros, string $orden, int $limite, int $desde): array -> una página de portátiles: WHERE con parámetros para los filtros y ORDER BY de la lista blanca
    public function buscar(array $filtros, string $orden, int $limite, int $desde): array
    {
        [$where, $valores] = self::where($filtros);
        // $orden NO viene del cliente: es un valor de la lista blanca del controlador (ORDER BY no admite parámetros ?)
        $consulta = $this->bd->prepare(self::COLUMNAS . "$where ORDER BY $orden LIMIT ? OFFSET ?");
        $consulta->execute([...$valores, $limite, $desde]);
        return $consulta->fetchAll();
    }

    // public function contar(array $filtros): int -> cuántos portátiles cumplen los filtros (para X-Total-Count)
    public function contar(array $filtros): int
    {
        [$where, $valores] = self::where($filtros);
        $consulta = $this->bd->prepare("SELECT COUNT(*) FROM portatiles$where");
        $consulta->execute($valores);
        return (int) $consulta->fetchColumn();
    }

    // private static function where(array $filtros): array -> [" WHERE estado = ? AND carro = ?", valores] con las columnas permitidas
    private static function where(array $filtros): array
    {
        $condiciones = [];
        $valores = [];
        foreach (['estado', 'carro'] as $columna) {          // los nombres de columna, de esta lista, nunca del cliente
            if (isset($filtros[$columna])) {
                $condiciones[] = "$columna = ?";
                $valores[] = $filtros[$columna];
            }
        }
        return [$condiciones === [] ? '' : ' WHERE ' . implode(' AND ', $condiciones), $valores];
    }

    // public function buscarPorId(int $id): ?array -> el portátil con ese id o null
    public function buscarPorId(int $id): ?array
    {
        $consulta = $this->bd->prepare(self::COLUMNAS . ' WHERE id = ?');
        $consulta->execute([$id]);
        return $consulta->fetch() ?: null;
    }
}
