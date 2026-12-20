<?php
/*
 * >>> PASO 2 de 6: estructura del proyecto: arranque con Composer, clase abstracta Conexion, Equipo, Mensaje, Vista con Blade, plantilla común e inicio -> instalación <<<
 *
 * Clases\Equipo: hereda de Conexion y tiene todas las consultas de la tabla equipos (las páginas no escriben SQL).
 */
namespace Clases;

use DateTime;

// class Equipo extends Conexion: tipos y aulas posibles y un método por cada consulta
class Equipo extends Conexion
{
    // constantes TIPOS (los del ENUM de la tabla) y AULAS
    public const TIPOS = ['Portátil', 'Sobremesa', 'Monitor', 'Impresora', 'Proyector'];
    public const AULAS = ['A-01', 'A-02', 'B-11', 'B-12', 'Biblioteca', 'Departamento'];

    // public function hayEquipos(): bool -> ¿tiene filas la tabla?
    public function hayEquipos(): bool
    {
        return (int) self::$pdo->query('SELECT COUNT(*) FROM equipos')->fetchColumn() > 0;
    }

    // TODO: public function listar(?string $aula): array -> equipos (de un aula o de todas) ordenados por aula y tipo

    // TODO: public function contarPorAula(): array -> ['A-01' => 4, 'B-11' => 2, ...]

    // TODO: public function borrarTodo(): void -> vacía la tabla (y reinicia los id)

    // TODO: public function insertar(array $datos): void -> INSERT preparado (numero_serie '' se guarda como NULL)

    // TODO: public function existe(string $columna, string $valor): bool -> ¿hay ya un equipo con ese código o número de serie?

    // TODO: public function nuevoCodigo(): string -> "RD" + año (2 cifras) + 6 cifras al azar que no esté en la tabla

    // TODO: public function buscar(int $id): ?object -> el equipo con ese id (o null)

    // TODO: public function borrar(int $id): void -> DELETE preparado

    // TODO: public static function validar(array $datos): array -> errores de cada campo (vacío si todo está bien)
}
