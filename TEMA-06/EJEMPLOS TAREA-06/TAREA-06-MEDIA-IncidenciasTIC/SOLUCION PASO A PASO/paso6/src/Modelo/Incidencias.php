<?php
/*
 * src/Modelo/Incidencias.php: todo el SQL de las incidencias (y de las aulas), con consultas preparadas.
 * No sabe nada de Jaxon ni de HTML: devuelve arrays y números.
 */
// final class Incidencias extends Conexion: métodos static con las consultas
declare(strict_types=1);

namespace Tic\Modelo;

final class Incidencias extends Conexion
{
    // const CONSULTA: la incidencia con el nombre del aula y el de quien la creó (JOIN de las tres tablas)
    private const CONSULTA = 'SELECT i.id, i.aula_id, a.nombre AS aula, i.equipo, i.descripcion, i.estado, i.comentario,
            i.usuario_id, u.nombre AS autor, i.creada
        FROM incidencias i JOIN aulas a ON a.id = i.aula_id JOIN usuarios u ON u.id = i.usuario_id';

    // public static contadores(): array -> ['abierta' => 3, 'en_curso' => 2, 'resuelta' => 2] (GROUP BY; 0 si no hay)
    public static function contadores(): array
    {
        $contadores = [];
        foreach (Estado::cases() as $estado) {
            $contadores[$estado->value] = 0;
        }
        foreach (self::pdo()->query('SELECT estado, COUNT(*) AS total FROM incidencias GROUP BY estado') as $fila) {
            $contadores[$fila['estado']] = (int) $fila['total'];
        }
        return $contadores;
    }

    // public static aulas(): array -> [id => nombre] para los desplegables (y para validar el aula elegida)
    public static function aulas(): array
    {
        $aulas = [];
        foreach (self::pdo()->query('SELECT id, nombre FROM aulas ORDER BY nombre') as $fila) {
            $aulas[(int) $fila['id']] = $fila['nombre'];
        }
        return $aulas;
    }

    // public static listar(?int $aulaId, ?Estado $estado, string $texto): array -> las incidencias filtradas, las más nuevas primero
    public static function listar(?int $aulaId = null, ?Estado $estado = null, string $texto = ''): array
    {
        // una condición con ? por cada filtro: los valores nunca se pegan en el SQL
        $condiciones = [];
        $valores = [];
        if ($aulaId !== null) {
            $condiciones[] = 'i.aula_id = ?';
            $valores[] = $aulaId;
        }
        if ($estado !== null) {
            $condiciones[] = 'i.estado = ?';
            $valores[] = $estado->value;
        }
        if ($texto !== '') {
            $condiciones[] = '(i.equipo LIKE ? OR i.descripcion LIKE ?)';
            $patron = '%' . addcslashes($texto, '%_\\') . '%';      // un % o un _ escrito por el usuario se busca tal cual
            $valores[] = $patron;
            $valores[] = $patron;
        }
        $sql = self::CONSULTA . ($condiciones === [] ? '' : ' WHERE ' . implode(' AND ', $condiciones))
            . ' ORDER BY i.creada DESC, i.id DESC';
        $consulta = self::pdo()->prepare($sql);
        $consulta->execute($valores);
        return $consulta->fetchAll();
    }

    // public static buscar(int $id): ?array -> una incidencia (con aula y autor) o null
    public static function buscar(int $id): ?array
    {
        $consulta = self::pdo()->prepare(self::CONSULTA . ' WHERE i.id = ?');
        $consulta->execute([$id]);
        $fila = $consulta->fetch();
        return $fila === false ? null : $fila;
    }

    // public static crear(int $aulaId, string $equipo, string $descripcion, int $usuarioId): int -> INSERT y el id nuevo
    public static function crear(int $aulaId, string $equipo, string $descripcion, int $usuarioId): int
    {
        $consulta = self::pdo()->prepare(
            'INSERT INTO incidencias (aula_id, equipo, descripcion, usuario_id) VALUES (?, ?, ?, ?)'
        );
        $consulta->execute([$aulaId, $equipo, $descripcion, $usuarioId]);
        return (int) self::pdo()->lastInsertId();
    }

    // public static cambiarEstado(int $id, Estado $actual, Estado $nuevo, ?string $comentario): bool -> UPDATE solo si sigue en $actual
    public static function cambiarEstado(int $id, Estado $actual, Estado $nuevo, ?string $comentario): bool
    {
        // "AND estado = ?": si otra persona la ha cambiado entretanto, no se toca (rowCount() = 0)
        $consulta = self::pdo()->prepare(
            'UPDATE incidencias SET estado = ?, comentario = ?, actualizada = NOW() WHERE id = ? AND estado = ?'
        );
        $consulta->execute([$nuevo->value, $comentario, $id, $actual->value]);
        return $consulta->rowCount() === 1;
    }

    // public static borrar(int $id, ?int $autorId): bool -> DELETE; con $autorId, solo si es suya y está abierta
    public static function borrar(int $id, ?int $autorId): bool
    {
        if ($autorId === null) {                    // la coordinación
            $consulta = self::pdo()->prepare('DELETE FROM incidencias WHERE id = ?');
            $consulta->execute([$id]);
        } else {                                    // el profesorado: la regla se repite en el WHERE (segunda barrera)
            $consulta = self::pdo()->prepare('DELETE FROM incidencias WHERE id = ? AND usuario_id = ? AND estado = ?');
            $consulta->execute([$id, $autorId, Estado::Abierta->value]);
        }
        return $consulta->rowCount() === 1;
    }
}
