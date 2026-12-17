<?php
declare(strict_types=1);

namespace Clases;

/** Tabla "jugadores": consultas, comprobaciones e inserción. */
class Jugadores extends Conexion
{
    public const POSICIONES = ['Portero', 'Defensa', 'Lateral Izquierdo', 'Lateral Derecho', 'Central', 'Delantero'];

    private string $nombre = '';
    private string $apellidos = '';
    private ?int $dorsal = null;
    private string $posicion = 'Portero';
    private string $barcode = '';

    /** @return object[] */
    public function recuperarJugadores(): array
    {
        return $this->conexion->query('SELECT * FROM jugadores ORDER BY posicion, apellidos')->fetchAll();
    }

    public function existeDorsal(int $dorsal): bool
    {
        $stmt = $this->conexion->prepare('SELECT COUNT(*) FROM jugadores WHERE dorsal = :d');
        $stmt->execute([':d' => $dorsal]);
        return $stmt->fetchColumn() > 0;
    }

    public function existeBarcode(string $codigo): bool
    {
        $stmt = $this->conexion->prepare('SELECT COUNT(*) FROM jugadores WHERE barcode = :b');
        $stmt->execute([':b' => $codigo]);
        return $stmt->fetchColumn() > 0;
    }

    public function tieneDatos(): bool
    {
        return (int) $this->conexion->query('SELECT COUNT(*) FROM jugadores')->fetchColumn() > 0;
    }

    public function create(): void
    {
        $stmt = $this->conexion->prepare('INSERT INTO jugadores (nombre, apellidos, dorsal, posicion, barcode)
                                          VALUES (:n, :a, :d, :p, :b)');
        $stmt->execute([':n' => $this->nombre, ':a' => $this->apellidos, ':d' => $this->dorsal,
                        ':p' => $this->posicion, ':b' => $this->barcode]);
    }

    public function borrarTodo(): void
    {
        $this->conexion->exec('DELETE FROM jugadores');
    }

    /** true si es un EAN-13 correcto: 13 cifras y el dígito de control cuadra. */
    public static function eanValido(string $codigo): bool
    {
        if (preg_match('/^\d{13}$/', $codigo) !== 1) {
            return false;
        }
        $suma = 0;
        for ($i = 0; $i < 12; $i++) {
            $suma += (int) $codigo[$i] * ($i % 2 === 0 ? 1 : 3);   // pesos 1, 3, 1, 3...
        }
        return (10 - $suma % 10) % 10 === (int) $codigo[12];
    }

    // setters
    public function setNombre(string $nombre): void { $this->nombre = $nombre; }
    public function setApellidos(string $apellidos): void { $this->apellidos = $apellidos; }
    public function setDorsal(?int $dorsal): void { $this->dorsal = $dorsal; }
    public function setPosicion(string $posicion): void { $this->posicion = $posicion; }
    public function setBarcode(string $barcode): void { $this->barcode = $barcode; }
}
