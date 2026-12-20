<?php
/*
 * src/Modelo/Incidencias.php: todo el SQL de las incidencias (y de las aulas), con consultas preparadas.
 * No sabe nada de Jaxon ni de HTML: devuelve arrays y números.
 */
// TODO: final class Incidencias extends Conexion: métodos static con las consultas
    // TODO: const CONSULTA: la incidencia con el nombre del aula y el de quien la creó (JOIN de las tres tablas)
    // TODO: public static contadores(): array -> ['abierta' => 3, 'en_curso' => 2, 'resuelta' => 2] (GROUP BY; 0 si no hay)
    // TODO: public static aulas(): array -> [id => nombre] para los desplegables (y para validar el aula elegida)
    // TODO: public static listar(?int $aulaId, ?Estado $estado, string $texto): array -> las incidencias filtradas, las más nuevas primero
    // TODO: public static buscar(int $id): ?array -> una incidencia (con aula y autor) o null
    // TODO: public static crear(int $aulaId, string $equipo, string $descripcion, int $usuarioId): int -> INSERT y el id nuevo
    // TODO: public static cambiarEstado(int $id, Estado $actual, Estado $nuevo, ?string $comentario): bool -> UPDATE solo si sigue en $actual
    // TODO: public static borrar(int $id, ?int $autorId): bool -> DELETE; con $autorId, solo si es suya y está abierta
