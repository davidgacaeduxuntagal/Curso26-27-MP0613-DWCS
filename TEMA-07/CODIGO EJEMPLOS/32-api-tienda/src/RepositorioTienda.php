<?php
/*
 * Tienda\RepositorioTienda
 *  Acceso a los datos de la tienda (patrón repositorio): la API no escribe SQL, llama a estos métodos.
 *  Devuelve los datos ya "presentables" para un cliente de la API: números como int/float (MariaDB
 *  devuelve los DECIMAL como texto), nombres de campo claros y nada de columnas internas.
 *  Todas las consultas son preparadas; el ORDER BY solo admite columnas de una lista blanca.
 */
declare(strict_types=1);

namespace Tienda;

use PDO;

final class RepositorioTienda
{
    /** Columnas por las que se puede ordenar (nombre en la API => expresión SQL). */
    public const ORDENABLES = ['id' => 'id', 'nombre' => 'nombre', 'pvp' => 'pvp', 'familia' => 'familia'];

    public function __construct(private readonly PDO $pdo)
    {
    }

    // ---- familias y tiendas -------------------------------------------------------------------------

    /** @return list<array{cod: string, nombre: string}> */
    public function familias(): array
    {
        return $this->pdo->query('SELECT cod, nombre FROM familias ORDER BY nombre')->fetchAll();
    }

    public function familia(string $cod): ?array
    {
        $consulta = $this->pdo->prepare('SELECT cod, nombre FROM familias WHERE cod = ?');
        $consulta->execute([$cod]);
        return $consulta->fetch() ?: null;
    }

    /** @return list<array{id: int, nombre: string, tlf: ?string}> */
    public function tiendas(): array
    {
        $filas = $this->pdo->query('SELECT id, nombre, tlf FROM tiendas ORDER BY id')->fetchAll();
        return array_map(fn(array $t) => ['id' => (int) $t['id']] + $t, $filas);
    }

    public function tienda(int $id): ?array
    {
        $consulta = $this->pdo->prepare('SELECT id, nombre, tlf FROM tiendas WHERE id = ?');
        $consulta->execute([$id]);
        $fila = $consulta->fetch();
        return $fila === false ? null : ['id' => (int) $fila['id']] + $fila;
    }

    // ---- productos ----------------------------------------------------------------------------------

    /**
     * Productos que cumplen los filtros, ordenados y paginados.
     *
     * @param array{familia?: string, pvpMin?: float, pvpMax?: float, buscar?: string} $filtros
     * @param list<array{0: string, 1: string}> $orden por ejemplo [['pvp', 'DESC'], ['nombre', 'ASC']]
     */
    public function productos(array $filtros = [], array $orden = [], int $limite = 100, int $desplazamiento = 0): array
    {
        [$where, $valores] = $this->condiciones($filtros);
        $partes = [];
        foreach ($orden as [$campo, $sentido]) {
            $partes[] = self::ORDENABLES[$campo] . ($sentido === 'DESC' ? ' DESC' : ' ASC');   // solo de la lista blanca
        }
        $partes[] = 'id ASC';                                    // desempate: el orden siempre es el mismo
        $sql = "SELECT * FROM productos $where ORDER BY " . implode(', ', $partes) . ' LIMIT :limite OFFSET :desplazamiento';
        $consulta = $this->pdo->prepare($sql);
        foreach ($valores as $nombre => $valor) {
            $consulta->bindValue($nombre, $valor);
        }
        $consulta->bindValue(':limite', $limite, PDO::PARAM_INT);
        $consulta->bindValue(':desplazamiento', $desplazamiento, PDO::PARAM_INT);
        $consulta->execute();
        return array_map([$this, 'presentar'], $consulta->fetchAll());
    }

    /** Cuántos productos cumplen los filtros (para el total de la paginación). */
    public function contarProductos(array $filtros = []): int
    {
        [$where, $valores] = $this->condiciones($filtros);
        $consulta = $this->pdo->prepare("SELECT count(*) FROM productos $where");
        $consulta->execute($valores);
        return (int) $consulta->fetchColumn();
    }

    /** Productos con id mayor que $despuesDe (paginación por cursor: rápida aunque haya millones). */
    public function productosDesde(int $despuesDe, int $limite): array
    {
        $consulta = $this->pdo->prepare('SELECT * FROM productos WHERE id > ? ORDER BY id LIMIT ?');
        $consulta->bindValue(1, $despuesDe, PDO::PARAM_INT);
        $consulta->bindValue(2, $limite, PDO::PARAM_INT);
        $consulta->execute();
        return array_map([$this, 'presentar'], $consulta->fetchAll());
    }

    public function producto(int $id): ?array
    {
        $consulta = $this->pdo->prepare('SELECT * FROM productos WHERE id = ?');
        $consulta->execute([$id]);
        $fila = $consulta->fetch();
        return $fila === false ? null : $this->presentar($fila);
    }

    /** El producto con ese nombre corto (es UNIQUE en la tabla), o null. */
    public function productoPorNombreCorto(string $nombreCorto): ?array
    {
        $consulta = $this->pdo->prepare('SELECT * FROM productos WHERE nombre_corto = ?');
        $consulta->execute([$nombreCorto]);
        $fila = $consulta->fetch();
        return $fila === false ? null : $this->presentar($fila);
    }

    /** Crea un producto (datos ya validados) y devuelve su id. */
    public function crearProducto(array $p): int
    {
        $consulta = $this->pdo->prepare('INSERT INTO productos (nombre, nombre_corto, descripcion, pvp, familia)
                                         VALUES (?, ?, ?, ?, ?)');
        $consulta->execute([$p['nombre'], $p['nombre_corto'], $p['descripcion'] ?? null, $p['pvp'], $p['familia']]);
        return (int) $this->pdo->lastInsertId();
    }

    /** Cambia los campos indicados (los demás se quedan como estaban). */
    public function modificarProducto(int $id, array $cambios): void
    {
        $nuevo = $cambios + ($this->producto($id) ?? []);
        $consulta = $this->pdo->prepare('UPDATE productos SET nombre = ?, nombre_corto = ?, descripcion = ?, pvp = ?, familia = ?
                                         WHERE id = ?');
        $consulta->execute([$nuevo['nombre'], $nuevo['nombre_corto'], $nuevo['descripcion'], $nuevo['pvp'], $nuevo['familia'], $id]);
    }

    /** Borra el producto (y su stock: ON DELETE CASCADE). false si no existía. */
    public function borrarProducto(int $id): bool
    {
        $consulta = $this->pdo->prepare('DELETE FROM productos WHERE id = ?');
        $consulta->execute([$id]);
        return $consulta->rowCount() === 1;
    }

    // ---- stock --------------------------------------------------------------------------------------

    /** Unidades del producto en CADA tienda (0 si no hay fila en stocks). */
    public function stock(int $producto): array
    {
        $consulta = $this->pdo->prepare('SELECT t.id AS tienda, t.nombre, COALESCE(s.unidades, 0) AS unidades
                                         FROM tiendas t LEFT JOIN stocks s ON s.tienda = t.id AND s.producto = ?
                                         ORDER BY t.id');
        $consulta->execute([$producto]);
        return array_map(fn(array $f) => ['tienda' => (int) $f['tienda'], 'nombre' => $f['nombre'], 'unidades' => (int) $f['unidades']],
                         $consulta->fetchAll());
    }

    /** Unidades del producto en una tienda (0 si no hay fila: es lo que devolvía getStock). */
    public function unidades(int $producto, int $tienda): int
    {
        $consulta = $this->pdo->prepare('SELECT unidades FROM stocks WHERE producto = ? AND tienda = ?');
        $consulta->execute([$producto, $tienda]);
        return (int) $consulta->fetchColumn();
    }

    /** Fija las unidades (crea la fila si no existe). Devuelve true si la fila ya existía. */
    public function fijarUnidades(int $producto, int $tienda, int $unidades): bool
    {
        $consulta = $this->pdo->prepare('SELECT count(*) FROM stocks WHERE producto = ? AND tienda = ?');
        $consulta->execute([$producto, $tienda]);
        $existia = (int) $consulta->fetchColumn() === 1;
        $consulta = $this->pdo->prepare('INSERT INTO stocks (producto, tienda, unidades) VALUES (?, ?, ?)
                                         ON DUPLICATE KEY UPDATE unidades = VALUES(unidades)');
        $consulta->execute([$producto, $tienda, $unidades]);
        return $existia;
    }

    // ---- usuarios -----------------------------------------------------------------------------------

    /** ¿Usuario y contraseña correctos? (la tabla guarda el hash de password_hash()). */
    public function comprobarUsuario(string $usuario, string $clave): bool
    {
        $consulta = $this->pdo->prepare('SELECT pass FROM usuarios WHERE usuario = ?');
        $consulta->execute([$usuario]);
        $hash = $consulta->fetchColumn();
        return $hash !== false && password_verify($clave, $hash);
    }

    // ---- privados -----------------------------------------------------------------------------------

    /** WHERE y valores de los filtros (siempre con parámetros: nada de concatenar lo que llega). */
    private function condiciones(array $filtros): array
    {
        $condiciones = [];
        $valores = [];
        if (isset($filtros['familia'])) {
            $condiciones[] = 'familia = :familia';
            $valores[':familia'] = $filtros['familia'];
        }
        if (isset($filtros['pvpMin'])) {
            $condiciones[] = 'pvp >= :pvpMin';
            $valores[':pvpMin'] = $filtros['pvpMin'];
        }
        if (isset($filtros['pvpMax'])) {
            $condiciones[] = 'pvp <= :pvpMax';
            $valores[':pvpMax'] = $filtros['pvpMax'];
        }
        if (isset($filtros['buscar'])) {
            $condiciones[] = '(nombre LIKE :buscar OR nombre_corto LIKE :buscar2)';
            $valores[':buscar'] = $valores[':buscar2'] = '%' . $filtros['buscar'] . '%';
        }
        $where = $condiciones === [] ? '' : 'WHERE ' . implode(' AND ', $condiciones);
        return [$where, $valores];
    }

    /** Fila de la base de datos -> producto tal como lo verá el cliente de la API. */
    private function presentar(array $fila): array
    {
        return [
            'id' => (int) $fila['id'],
            'nombre' => $fila['nombre'],
            'nombre_corto' => $fila['nombre_corto'],
            'descripcion' => $fila['descripcion'],
            'pvp' => (float) $fila['pvp'],
            'familia' => $fila['familia'],
        ];
    }
}
