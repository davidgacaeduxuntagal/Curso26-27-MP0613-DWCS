<?php
/*
 * Baio\RepositorioPlatos
 *  Acceso a los datos de la carta (patrón repositorio, como en los apuntes de bases de datos): la API no
 *  escribe SQL, llama a estos métodos. Devuelve los platos ya "presentables": precio como float,
 *  vegetariano como bool, alérgenos como lista y la categoría por su nombre.
 *  Todas las consultas son preparadas; el ORDER BY solo admite columnas de una lista blanca.
 */
declare(strict_types=1);

namespace Baio;

use PDO;

final class RepositorioPlatos
{
    /** Columnas por las que se puede ordenar (nombre en la API => expresión SQL). */
    public const ORDENABLES = ['id' => 'p.id', 'nombre' => 'p.nombre', 'precio' => 'p.precio', 'categoria' => 'c.nombre'];

    /** Número de consultas SQL ejecutadas (para ver el problema N+1 en GraphQL). */
    public int $consultas = 0;

    public function __construct(private readonly PDO $pdo)
    {
    }

    /**
     * Platos que cumplen los filtros, ordenados y paginados.
     *
     * @param array{categoria?: string, vegetariano?: bool, precioMax?: float, buscar?: string, sinAlergeno?: string} $filtros
     * @param list<array{0: string, 1: string}> $orden por ejemplo [['precio', 'DESC'], ['nombre', 'ASC']]
     */
    public function listar(array $filtros = [], array $orden = [], int $limite = 100, int $desplazamiento = 0): array
    {
        [$where, $valores] = $this->condiciones($filtros);
        $partes = [];
        foreach ($orden as [$campo, $sentido]) {
            $partes[] = self::ORDENABLES[$campo] . ($sentido === 'DESC' ? ' DESC' : ' ASC');
        }
        $partes[] = 'p.id ASC';                                    // desempate: el orden siempre es el mismo
        $sql = "SELECT p.*, c.nombre AS categoria FROM platos p JOIN categorias c ON c.id = p.categoria_id
                $where ORDER BY " . implode(', ', $partes) . ' LIMIT :limite OFFSET :desplazamiento';
        $consulta = $this->pdo->prepare($sql);
        foreach ($valores as $nombre => $valor) {
            $consulta->bindValue($nombre, $valor);
        }
        $consulta->bindValue(':limite', $limite, PDO::PARAM_INT);
        $consulta->bindValue(':desplazamiento', $desplazamiento, PDO::PARAM_INT);
        $consulta->execute();
        $this->consultas++;
        return array_map([$this, 'presentar'], $consulta->fetchAll());
    }

    /** Cuántos platos cumplen los filtros (para el total de la paginación). */
    public function contar(array $filtros = []): int
    {
        [$where, $valores] = $this->condiciones($filtros);
        $consulta = $this->pdo->prepare("SELECT count(*) FROM platos p JOIN categorias c ON c.id = p.categoria_id $where");
        $consulta->execute($valores);
        $this->consultas++;
        return (int) $consulta->fetchColumn();
    }

    /** Platos con id mayor que $despuesDe (paginación por cursor: rápida aunque haya millones). */
    public function listarDesde(int $despuesDe, int $limite): array
    {
        $consulta = $this->pdo->prepare('SELECT p.*, c.nombre AS categoria FROM platos p JOIN categorias c ON c.id = p.categoria_id
                                         WHERE p.id > ? ORDER BY p.id LIMIT ?');
        $consulta->bindValue(1, $despuesDe, PDO::PARAM_INT);
        $consulta->bindValue(2, $limite, PDO::PARAM_INT);
        $consulta->execute();
        $this->consultas++;
        return array_map([$this, 'presentar'], $consulta->fetchAll());
    }

    public function buscar(int $id): ?array
    {
        $consulta = $this->pdo->prepare('SELECT p.*, c.nombre AS categoria FROM platos p JOIN categorias c ON c.id = p.categoria_id WHERE p.id = ?');
        $consulta->execute([$id]);
        $this->consultas++;
        $fila = $consulta->fetch();
        return $fila === false ? null : $this->presentar($fila);
    }

    /** Varios platos de una vez (para evitar el problema N+1): id => plato. */
    public function buscarVarios(array $ids): array
    {
        if ($ids === []) {
            return [];
        }
        $huecos = implode(',', array_fill(0, count($ids), '?'));
        $consulta = $this->pdo->prepare("SELECT p.*, c.nombre AS categoria FROM platos p JOIN categorias c ON c.id = p.categoria_id WHERE p.id IN ($huecos)");
        $consulta->execute(array_values($ids));
        $this->consultas++;
        $resultado = [];
        foreach ($consulta->fetchAll() as $fila) {
            $resultado[(int) $fila['id']] = $this->presentar($fila);
        }
        return $resultado;
    }

    /** Crea un plato (datos ya validados) y devuelve su id. */
    public function crear(array $plato, string $ahora = '2026-10-23T10:00:00+02:00'): int
    {
        $consulta = $this->pdo->prepare('INSERT INTO platos (nombre, categoria_id, precio, vegetariano, alergenos, actualizado)
                                         VALUES (?, ?, ?, ?, ?, ?)');
        $consulta->execute([
            $plato['nombre'], $this->idCategoria($plato['categoria']), $plato['precio'],
            (int) ($plato['vegetariano'] ?? false), implode(',', $plato['alergenos'] ?? []), $ahora,
        ]);
        $this->consultas++;
        return (int) $this->pdo->lastInsertId();
    }

    /** Cambia los campos indicados (los demás se quedan como estaban). Devuelve false si no existe. */
    public function modificar(int $id, array $cambios, string $ahora = '2026-10-23T10:00:00+02:00'): bool
    {
        $actual = $this->buscar($id);
        if ($actual === null) {
            return false;
        }
        $nuevo = $cambios + $actual;
        $consulta = $this->pdo->prepare('UPDATE platos SET nombre = ?, categoria_id = ?, precio = ?, vegetariano = ?,
                                         alergenos = ?, version = version + 1, actualizado = ? WHERE id = ?');
        $consulta->execute([
            $nuevo['nombre'], $this->idCategoria($nuevo['categoria']), $nuevo['precio'],
            (int) $nuevo['vegetariano'], implode(',', $nuevo['alergenos']), $ahora, $id,
        ]);
        $this->consultas++;
        return true;
    }

    public function borrar(int $id): bool
    {
        $consulta = $this->pdo->prepare('DELETE FROM platos WHERE id = ?');
        $consulta->execute([$id]);
        $this->consultas++;
        return $consulta->rowCount() === 1;
    }

    /** @return list<string> */
    public function categorias(): array
    {
        $this->consultas++;
        return $this->pdo->query('SELECT nombre FROM categorias ORDER BY id')->fetchAll(PDO::FETCH_COLUMN);
    }

    public function opiniones(int $platoId): array
    {
        $consulta = $this->pdo->prepare('SELECT id, autor, puntuacion, texto, fecha FROM opiniones WHERE plato_id = ? ORDER BY id');
        $consulta->execute([$platoId]);
        $this->consultas++;
        return array_map(fn(array $o) => ['id' => (int) $o['id'], 'puntuacion' => (int) $o['puntuacion']] + $o, $consulta->fetchAll());
    }

    /** Opiniones de varios platos en UNA consulta: plato_id => lista de opiniones. */
    public function opinionesDeVarios(array $platoIds): array
    {
        $resultado = array_fill_keys($platoIds, []);
        if ($platoIds === []) {
            return $resultado;
        }
        $huecos = implode(',', array_fill(0, count($platoIds), '?'));
        $consulta = $this->pdo->prepare("SELECT id, plato_id, autor, puntuacion, texto, fecha FROM opiniones WHERE plato_id IN ($huecos) ORDER BY id");
        $consulta->execute(array_values($platoIds));
        $this->consultas++;
        foreach ($consulta->fetchAll() as $o) {
            $platoId = (int) $o['plato_id'];
            unset($o['plato_id']);
            $resultado[$platoId][] = ['id' => (int) $o['id'], 'puntuacion' => (int) $o['puntuacion']] + $o;
        }
        return $resultado;
    }

    public function crearOpinion(int $platoId, string $autor, int $puntuacion, string $texto, string $fecha = '2026-10-23'): int
    {
        $consulta = $this->pdo->prepare('INSERT INTO opiniones (plato_id, autor, puntuacion, texto, fecha) VALUES (?, ?, ?, ?, ?)');
        $consulta->execute([$platoId, $autor, $puntuacion, $texto, $fecha]);
        $this->consultas++;
        return (int) $this->pdo->lastInsertId();
    }

    /** Rol del usuario si la contraseña es correcta; null si no. */
    public function comprobarUsuario(string $usuario, string $clave): ?string
    {
        $consulta = $this->pdo->prepare('SELECT clave, rol FROM usuarios WHERE usuario = ?');
        $consulta->execute([$usuario]);
        $this->consultas++;
        $fila = $consulta->fetch();
        return $fila !== false && password_verify($clave, $fila['clave']) ? $fila['rol'] : null;
    }

    // ---- privados ---------------------------------------------------------------------------------

    /** WHERE y valores de los filtros (siempre con parámetros: nada de concatenar lo que llega). */
    private function condiciones(array $filtros): array
    {
        $condiciones = [];
        $valores = [];
        if (isset($filtros['categoria'])) {
            $condiciones[] = 'c.nombre = :categoria';
            $valores[':categoria'] = $filtros['categoria'];
        }
        if (isset($filtros['vegetariano'])) {
            $condiciones[] = 'p.vegetariano = :vegetariano';
            $valores[':vegetariano'] = (int) $filtros['vegetariano'];
        }
        if (isset($filtros['precioMax'])) {
            $condiciones[] = 'p.precio <= :precioMax';
            $valores[':precioMax'] = $filtros['precioMax'];
        }
        if (isset($filtros['buscar'])) {
            $condiciones[] = 'p.nombre LIKE :buscar';
            $valores[':buscar'] = '%' . $filtros['buscar'] . '%';
        }
        if (isset($filtros['sinAlergeno'])) {
            $condiciones[] = "(',' || p.alergenos || ',') NOT LIKE :sinAlergeno";
            $valores[':sinAlergeno'] = '%,' . $filtros['sinAlergeno'] . ',%';
        }
        $where = $condiciones === [] ? '' : 'WHERE ' . implode(' AND ', $condiciones);
        return [$where, $valores];
    }

    private function idCategoria(string $nombre): int
    {
        $consulta = $this->pdo->prepare('SELECT id FROM categorias WHERE nombre = ?');
        $consulta->execute([$nombre]);
        $this->consultas++;
        return (int) $consulta->fetchColumn();
    }

    /** Fila de la base de datos -> plato tal como lo verá el cliente de la API. */
    private function presentar(array $fila): array
    {
        return [
            'id' => (int) $fila['id'],
            'nombre' => $fila['nombre'],
            'categoria' => $fila['categoria'],
            'precio' => (float) $fila['precio'],
            'vegetariano' => (bool) $fila['vegetariano'],
            'alergenos' => $fila['alergenos'] === '' ? [] : explode(',', $fila['alergenos']),
            'version' => (int) $fila['version'],
            'actualizado' => $fila['actualizado'],
        ];
    }
}
