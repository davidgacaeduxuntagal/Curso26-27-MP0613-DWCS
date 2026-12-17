<?php
/*
 * Prestamos\Datos\PortatilRepositorio: todo el SQL de la tabla portatiles. Devuelve arrays con las claves que
 * ve el cliente de la API (id, codigo, carro, modelo, estado).
 */

// TODO: final class PortatilRepositorio: recibe la conexión PDO en el constructor
    // TODO: const ESTADOS: los estados posibles de un portátil (lista blanca del filtro)
    // TODO: public function buscar(array $filtros, string $orden, int $limite, int $desde): array -> una página de portátiles: WHERE con parámetros para los filtros y ORDER BY de la lista blanca
    // TODO: public function contar(array $filtros): int -> cuántos portátiles cumplen los filtros (para X-Total-Count)
    // TODO: private static function where(array $filtros): array -> [" WHERE estado = ? AND carro = ?", valores] con las columnas permitidas
    // TODO: public function buscarPorId(int $id): ?array -> el portátil con ese id o null
