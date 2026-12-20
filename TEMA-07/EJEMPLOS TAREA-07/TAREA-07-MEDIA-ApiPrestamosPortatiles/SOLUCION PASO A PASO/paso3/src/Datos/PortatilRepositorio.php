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
    // TODO: const ESTADOS: los estados posibles de un portátil (lista blanca del filtro)

    private const COLUMNAS = 'SELECT id, codigo, carro, modelo, estado FROM portatiles';

    public function __construct(private readonly PDO $bd)
    {
    }

    // TODO: public function buscar(array $filtros, string $orden, int $limite, int $desde): array -> una página de portátiles: WHERE con parámetros para los filtros y ORDER BY de la lista blanca
    public function buscar(): array
    {
        // provisional: todos los portátiles, sin filtros ni páginas
        return $this->bd->query(self::COLUMNAS . ' ORDER BY codigo')->fetchAll();
    }

    // TODO: public function contar(array $filtros): int -> cuántos portátiles cumplen los filtros (para X-Total-Count)

    // TODO: private static function where(array $filtros): array -> [" WHERE estado = ? AND carro = ?", valores] con las columnas permitidas

    // public function buscarPorId(int $id): ?array -> el portátil con ese id o null
    public function buscarPorId(int $id): ?array
    {
        $consulta = $this->bd->prepare(self::COLUMNAS . ' WHERE id = ?');
        $consulta->execute([$id]);
        return $consulta->fetch() ?: null;
    }
}
