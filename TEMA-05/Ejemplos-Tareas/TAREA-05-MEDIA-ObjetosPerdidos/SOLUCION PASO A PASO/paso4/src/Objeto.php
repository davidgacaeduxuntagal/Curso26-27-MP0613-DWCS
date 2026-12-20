<?php
/*
 * Perdidos\Objeto: el MODELO de un objeto encontrado. Solo guarda datos y reglas (categorías, estados,
 * validación); no sabe nada de SQL ni de HTML: el SQL está en ObjetoRepositorio y el HTML en views/.
 */
// tipos estrictos, namespace Perdidos y las clases que se usan
declare(strict_types=1);

namespace Perdidos;

use DateTimeImmutable;

// final class Objeto: propiedades readonly (un objeto no cambia: si se devuelve, se lee otra vez de la base de datos)
final class Objeto
{
    // constantes CATEGORIAS y ESTADOS: los mismos valores que los ENUM de la tabla (listas blancas)
    public const CATEGORIAS = ['ropa', 'electrónica', 'material escolar', 'llaves', 'otros'];
    public const ESTADOS = ['custodia', 'devuelto'];

    // __construct(...) con promoción de propiedades: codigo, descripcion, categoria, lugar, fechaHallazgo, estado, devueltoA, fechaDevolucion
    public function __construct(
        public readonly string $codigo,
        public readonly string $descripcion,
        public readonly string $categoria,
        public readonly string $lugar,
        public readonly DateTimeImmutable $fechaHallazgo,
        public readonly string $estado = 'custodia',
        public readonly ?string $devueltoA = null,
        public readonly ?DateTimeImmutable $fechaDevolucion = null,
    ) {
    }

    // public static function desdeFila(array $fila): self -> crea un Objeto con una fila de la tabla (fechas como DateTimeImmutable)
    public static function desdeFila(array $fila): self
    {
        return new self(
            $fila['codigo'],
            $fila['descripcion'],
            $fila['categoria'],
            $fila['lugar'],
            new DateTimeImmutable($fila['fecha_hallazgo']),
            $fila['estado'],
            $fila['devuelto_a'],
            $fila['fecha_devolucion'] === null ? null : new DateTimeImmutable($fila['fecha_devolucion']),
        );
    }

    // public function estaDevuelto(): bool
    public function estaDevuelto(): bool
    {
        return $this->estado === 'devuelto';
    }

    // TODO: public static function validar(array $datos): array -> errores de cada campo del alta (vacío si todo está bien)
}
