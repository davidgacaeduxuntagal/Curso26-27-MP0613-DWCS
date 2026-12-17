<?php
declare(strict_types=1);

namespace Clases;

/** Tabla "votos": una valoración (de 1 a 5) de un usuario a un producto. */
class Voto extends Conexion
{
    /** Guarda el voto. La clave única (idPr, idUs) impide que un usuario vote dos veces el mismo producto. */
    public function crear(int $idProducto, string $usuario, int $cantidad): void
    {
        $stmt = $this->conexion->prepare('INSERT INTO votos (cantidad, idPr, idUs) VALUES (:c, :ip, :iu)');
        $stmt->execute([':c' => $cantidad, ':ip' => $idProducto, ':iu' => $usuario]);
    }

    /** true si el usuario todavía no ha votado ese producto. */
    public function puedeVotar(string $usuario, int $idProducto): bool
    {
        $stmt = $this->conexion->prepare('SELECT COUNT(*) FROM votos WHERE idPr = :p AND idUs = :u');
        $stmt->execute([':p' => $idProducto, ':u' => $usuario]);
        return (int) $stmt->fetchColumn() === 0;
    }

    /** @return array{total: int, media: float} número de votos y media (0 si no tiene votos) */
    public function resumen(int $idProducto): array
    {
        $stmt = $this->conexion->prepare('SELECT COUNT(*) AS total, COALESCE(AVG(cantidad), 0) AS media FROM votos WHERE idPr = :p');
        $stmt->execute([':p' => $idProducto]);
        $fila = $stmt->fetch();
        return ['total' => (int) $fila->total, 'media' => (float) $fila->media];
    }
}
