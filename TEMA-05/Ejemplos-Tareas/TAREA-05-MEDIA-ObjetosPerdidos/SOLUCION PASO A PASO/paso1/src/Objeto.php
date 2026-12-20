<?php
/*
 * Perdidos\Objeto: el MODELO de un objeto encontrado. Solo guarda datos y reglas (categorías, estados,
 * validación); no sabe nada de SQL ni de HTML: el SQL está en ObjetoRepositorio y el HTML en views/.
 */
// TODO: tipos estrictos, namespace Perdidos y las clases que se usan

// TODO: final class Objeto: propiedades readonly (un objeto no cambia: si se devuelve, se lee otra vez de la base de datos)
    // TODO: constantes CATEGORIAS y ESTADOS: los mismos valores que los ENUM de la tabla (listas blancas)
    // TODO: __construct(...) con promoción de propiedades: codigo, descripcion, categoria, lugar, fechaHallazgo, estado, devueltoA, fechaDevolucion
    // TODO: public static function desdeFila(array $fila): self -> crea un Objeto con una fila de la tabla (fechas como DateTimeImmutable)
    // TODO: public function estaDevuelto(): bool
    // TODO: public static function validar(array $datos): array -> errores de cada campo del alta (vacío si todo está bien)
