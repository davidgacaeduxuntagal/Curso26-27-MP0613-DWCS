<?php
/*
 * ej17_biblioteca.php — Ejercicio resuelto: préstamos de la biblioteca del instituto
 *
 * ENUNCIADO EJEMPLO: la biblioteca presta libros (15 días) y revistas (7 días). Programa las clases necesarias
 * usando una interfaz Prestable, una clase abstracta Material, un enum para el estado, una excepción propia y una
 * clase Biblioteca que se pueda contar con count() y recorrer con foreach (solo los materiales disponibles).
 */
declare(strict_types=1);

enum Estado: string
{
    case Disponible = 'disponible';
    case Prestado = 'prestado';
}

class PrestamoException extends RuntimeException
{
}

interface Prestable
{
    public function prestar(string $socio, DateTimeImmutable $fecha): DateTimeImmutable;
    public function devolver(): void;
}

abstract class Material implements Prestable
{
    protected Estado $estado = Estado::Disponible;
    protected ?string $socio = null;

    public function __construct(public readonly string $codigo, public readonly string $titulo)
    {
    }

    abstract protected function diasPrestamo(): int;

    public function prestar(string $socio, DateTimeImmutable $fecha): DateTimeImmutable
    {
        if ($this->estado === Estado::Prestado) {
            throw new PrestamoException("«{$this->titulo}» ya está prestado a {$this->socio}");
        }
        $this->estado = Estado::Prestado;
        $this->socio = $socio;
        return $fecha->modify('+' . $this->diasPrestamo() . ' days');
    }

    public function devolver(): void
    {
        $this->estado = Estado::Disponible;
        $this->socio = null;
    }

    public function estado(): Estado
    {
        return $this->estado;
    }
}

final class Libro extends Material
{
    protected function diasPrestamo(): int
    {
        return 15;
    }
}

final class Revista extends Material
{
    protected function diasPrestamo(): int
    {
        return 7;
    }
}

final class Biblioteca implements Countable, IteratorAggregate
{
    private array $fondos = [];

    public function anadir(Material $material): void
    {
        $this->fondos[$material->codigo] = $material;
    }

    public function buscar(string $codigo): Material
    {
        return $this->fondos[$codigo] ?? throw new PrestamoException("No existe el material $codigo");
    }

    public function count(): int
    {
        return count($this->fondos);
    }

    public function getIterator(): Generator             // recorre solo los disponibles
    {
        foreach ($this->fondos as $codigo => $material) {
            if ($material->estado() === Estado::Disponible) {
                yield $codigo => $material->titulo;
            }
        }
    }
}

$biblio = new Biblioteca();
$biblio->anadir(new Libro('L-001', 'Memorias dun neno labrego'));
$biblio->anadir(new Libro('L-002', 'Cien años de soledad'));
$biblio->anadir(new Revista('R-001', 'Muy Interesante, n.º 520'));

$hoy = new DateTimeImmutable('2026-10-16');
echo 'Devolver el ', $biblio->buscar('L-001')->prestar('Ana', $hoy)->format('d/m/Y'), "\n";          // 31/10/2026
echo 'Revista hasta el ', $biblio->buscar('R-001')->prestar('Brais', $hoy)->format('d/m/Y'), "\n";   // 23/10/2026
foreach ([['L-001', 'Carmen'], ['X-999', 'Diego']] as [$codigo, $socio]) {
    try {
        $biblio->buscar($codigo)->prestar($socio, $hoy);
    } catch (PrestamoException $e) {
        echo 'Error: ', $e->getMessage(), "\n";
        // «Memorias dun neno labrego» ya está prestado a Ana / No existe el material X-999
    }
}
echo count($biblio), ' materiales; disponibles: ', implode(', ', iterator_to_array($biblio)), "\n";
// 3 materiales; disponibles: Cien años de soledad
