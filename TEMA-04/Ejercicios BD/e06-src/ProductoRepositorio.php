<?php
/*
 * ProductoRepositorio.php (e06-src)
 *  Todo el SQL de la tabla "productos" en un solo sitio (patrón repositorio). Las páginas piden
 *  "la página 2 del catálogo" o "guarda este producto" y reciben objetos Producto: no ven ni SQL ni PDO.
 *  Recibe la conexión en el constructor (inyección de dependencias): la crea quien lo usa.
 */

final class ProductoRepositorio
{
    private const COLUMNAS = 'id, nombre, nombre_corto, descripcion, pvp, familia';

    /** Columnas por las que se puede ordenar (lista blanca): lo que llega de fuera => SQL fijo. */
    private const ORDENES = ['nombre' => 'nombre', 'precio' => 'pvp', 'codigo' => 'id'];

    public function __construct(private readonly PDO $pdo)
    {
    }

    /** El producto con ese id, o null si no existe. */
    public function buscar(int $id): ?Producto
    {
        $consulta = $this->pdo->prepare('SELECT ' . self::COLUMNAS . ' FROM productos WHERE id = ?');
        $consulta->execute([$id]);
        $fila = $consulta->fetch(PDO::FETCH_ASSOC);
        return $fila === false ? null : Producto::desdeFila($fila);
    }

    /** Cuántos productos hay (los que contienen $texto en el nombre o en el nombre corto, si se indica). */
    public function contar(string $texto = ''): int
    {
        [$where, $parametros] = $this->filtro($texto);
        $consulta = $this->pdo->prepare("SELECT COUNT(*) FROM productos $where");
        $consulta->execute($parametros);
        return (int) $consulta->fetchColumn();
    }

    /**
     * Una página del catálogo: $porPagina productos empezando en la página $pagina (la primera es la 1),
     * ordenados por 'nombre', 'precio' o 'codigo' (cualquier otro valor: por nombre).
     * @return Producto[]
     */
    public function pagina(int $pagina, int $porPagina, string $texto = '', string $orden = 'nombre', bool $descendente = false): array
    {
        [$where, $parametros] = $this->filtro($texto);
        $columna = self::ORDENES[$orden] ?? 'nombre';
        $sentido = $descendente ? 'DESC' : 'ASC';
        $consulta = $this->pdo->prepare('SELECT ' . self::COLUMNAS . " FROM productos $where "
            . "ORDER BY $columna $sentido, id LIMIT ? OFFSET ?");
        $parametros[] = max(1, $porPagina);
        $parametros[] = (max(1, $pagina) - 1) * max(1, $porPagina);
        foreach ($parametros as $posicion => $valor) {                 // con tipo: LIMIT funciona aunque la conexión emule
            $consulta->bindValue($posicion + 1, $valor, is_int($valor) ? PDO::PARAM_INT : PDO::PARAM_STR);
        }
        $consulta->execute();
        return array_map([Producto::class, 'desdeFila'], $consulta->fetchAll(PDO::FETCH_ASSOC));
    }

    /** [código => nombre] de las familias, para el <select> del formulario. */
    public function familias(): array
    {
        return $this->pdo->query('SELECT cod, nombre FROM familias ORDER BY nombre')->fetchAll(PDO::FETCH_KEY_PAIR);
    }

    /** Guarda un producto nuevo y lo devuelve con su id. */
    public function crear(Producto $producto): Producto
    {
        $alta = $this->pdo->prepare('INSERT INTO productos (nombre, nombre_corto, descripcion, pvp, familia) VALUES (?, ?, ?, ?, ?)');
        try {
            $alta->execute([$producto->nombre, $producto->nombreCorto, $producto->descripcion, $producto->pvp, $producto->familia]);
        } catch (PDOException $e) {
            throw $this->traducir($e, $producto);
        }
        return $producto->conId((int) $this->pdo->lastInsertId());
    }

    /** Guarda los cambios de un producto que ya existe. Devuelve false si no existe. */
    public function actualizar(Producto $producto): bool
    {
        $cambio = $this->pdo->prepare('UPDATE productos SET nombre = ?, nombre_corto = ?, descripcion = ?, pvp = ?, familia = ? WHERE id = ?');
        try {
            $cambio->execute([$producto->nombre, $producto->nombreCorto, $producto->descripcion, $producto->pvp, $producto->familia, $producto->id]);
        } catch (PDOException $e) {
            throw $this->traducir($e, $producto);
        }
        // 0 filas cambiadas puede ser "no existe" o "los datos eran los mismos" (ver e04-BD.php)
        return $cambio->rowCount() > 0 || $this->buscar((int) $producto->id) !== null;
    }

    /** Borra el producto (y, en cascada, su stock). Devuelve false si no existía. */
    public function borrar(int $id): bool
    {
        $baja = $this->pdo->prepare('DELETE FROM productos WHERE id = ?');
        $baja->execute([$id]);
        return $baja->rowCount() === 1;
    }

    /** WHERE de la búsqueda y sus parámetros (los comodines de LIKE escapados). */
    private function filtro(string $texto): array
    {
        $texto = trim($texto);
        if ($texto === '') {
            return ['', []];
        }
        $patron = '%' . addcslashes($texto, '%_\\') . '%';
        return ['WHERE nombre LIKE ? OR nombre_corto LIKE ?', [$patron, $patron]];
    }

    /** Convierte los errores previstos en excepciones propias; los demás, tal cual. */
    private function traducir(PDOException $e, Producto $producto): Throwable
    {
        return ($e->errorInfo[1] ?? null) === 1062 ? new NombreCortoRepetido($producto->nombreCorto, $e) : $e;
    }
}
