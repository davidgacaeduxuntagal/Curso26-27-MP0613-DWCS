<?php
declare(strict_types=1);
/*
 * ComicRepositorio.php — Todo el acceso a la base de datos
 *  Las páginas no escriben SQL: piden y entregan objetos Comic a esta clase. Todas las sentencias con datos del
 *  usuario son consultas preparadas. Los errores de la base de datos llegan como PDOException.
 */
// incluir Comic.php
require_once __DIR__ . '/Comic.php';

// class ComicRepositorio: recibe la conexión PDO en el constructor y tiene una función por cada consulta
class ComicRepositorio
{
    // POR_PAGINA: cómics en cada página del listado
    public const POR_PAGINA = 10;

    // la parte común de las consultas que devuelven cómics; los alias coinciden con las propiedades de Comic
    private const SELECT = 'SELECT c.id, c.titulo, c.numero, c.editorial, c.anio, c.precio, c.leido,
                                   e.nombre AS nombreEditorial
                            FROM comics c JOIN editoriales e ON e.id = c.editorial';

    public function __construct(private PDO $pdo)
    {
    }

    // comoComics(PDOStatement $consulta): array -> las filas como objetos Comic (FETCH_CLASS | FETCH_PROPS_LATE)
    private function comoComics(PDOStatement $consulta): array
    {
        // FETCH_CLASS crea un objeto Comic por fila y copia cada columna en la propiedad del mismo nombre (por eso
        // la consulta usa el alias nombreEditorial: una columna sin propiedad crearía una propiedad dinámica, que en
        // PHP 8.2 da el aviso "Creation of dynamic property is deprecated").
        // FETCH_PROPS_LATE: sin él, PDO copia primero las columnas y DESPUÉS llama al constructor, que volvería a
        // poner los valores por defecto (todos los cómics saldrían sin título y con precio 0). Con él, primero se
        // llama al constructor y después se copian las columnas.
        return $consulta->fetchAll(PDO::FETCH_CLASS | PDO::FETCH_PROPS_LATE, Comic::class);
    }

    // editoriales(): array -> [id => nombre] ordenadas por nombre (FETCH_KEY_PAIR), para los desplegables
    public function editoriales(): array
    {
        $consulta = $this->pdo->query('SELECT id, nombre FROM editoriales ORDER BY nombre');
        return $consulta->fetchAll(PDO::FETCH_KEY_PAIR);    // la 1.ª columna es la clave y la 2.ª, el valor
    }

    // contar(?int $editorial): int -> cuántos cómics hay (de esa editorial, o de todas si es null)
    public function contar(?int $editorial): int
    {
        if ($editorial === null) {
            return (int) $this->pdo->query('SELECT COUNT(*) FROM comics')->fetchColumn();
        }
        $consulta = $this->pdo->prepare('SELECT COUNT(*) FROM comics WHERE editorial = :editorial');
        $consulta->execute(['editorial' => $editorial]);
        return (int) $consulta->fetchColumn();              // fetchColumn(): el valor de la 1.ª columna
    }

    // todos(int $pagina, string $orden, ?int $editorial): array -> los cómics de UNA página, con el filtro y el orden pedidos
    public function todos(int $pagina, string $orden, ?int $editorial): array
    {
        // ORDER BY no admite marcadores: un marcador es un VALOR, no un nombre de columna. "ORDER BY :orden" con
        // 'precio' ordenaría por el texto constante 'precio', igual en todas las filas: no ordena nada. Por eso
        // el orden se escribe en el SQL, pero SOLO desde esta lista blanca: lo que llega por la URL nunca entra.
        $ordenSql = match ($orden) {
            'anio' => 'c.anio, c.titulo, c.numero',
            'precio' => 'c.precio, c.titulo, c.numero',
            default => 'c.titulo, c.numero',     // 'titulo' y cualquier otra cosa (por ejemplo "precio;DROP ...")
        };
        $sql = self::SELECT;
        if ($editorial !== null) {
            $sql .= ' WHERE c.editorial = :editorial';
        }
        $sql .= " ORDER BY $ordenSql, c.id LIMIT :lim OFFSET :off";

        $consulta = $this->pdo->prepare($sql);
        if ($editorial !== null) {
            $consulta->bindValue(':editorial', $editorial, PDO::PARAM_INT);
        }
        // LIMIT y OFFSET tienen que ser números: bindValue con PDO::PARAM_INT. (Con las preparadas emuladas,
        // execute(['lim' => '10']) los enviaría entre comillas, LIMIT '10', y MariaDB daría un error de sintaxis.)
        $consulta->bindValue(':lim', self::POR_PAGINA, PDO::PARAM_INT);
        $consulta->bindValue(':off', ($pagina - 1) * self::POR_PAGINA, PDO::PARAM_INT);   // página 2 -> salta 10
        $consulta->execute();
        return $this->comoComics($consulta);
    }

    // buscar(int $id): ?Comic -> el cómic con ese id, o null si no existe
    public function buscar(int $id): ?Comic
    {
        $consulta = $this->pdo->prepare(self::SELECT . ' WHERE c.id = :id');
        $consulta->execute(['id' => $id]);
        return $this->comoComics($consulta)[0] ?? null;     // ninguna fila -> array vacío -> null
    }

    // parametros(Comic $comic): array -> los valores para los marcadores del INSERT y del UPDATE
    private function parametros(Comic $comic): array
    {
        return [
            'titulo' => $comic->titulo,
            'numero' => $comic->numero,
            'editorial' => $comic->editorial,
            'anio' => $comic->anio,
            'precio' => $comic->precio,
            'leido' => (int) $comic->leido,      // true / false -> 1 / 0
        ];
    }

    // crear(Comic $comic): int -> INSERT preparado; devuelve el id nuevo. Un cómic repetido lanza PDOException (1062)
    public function crear(Comic $comic): int
    {
        $consulta = $this->pdo->prepare(
            'INSERT INTO comics (titulo, numero, editorial, anio, precio, leido)
             VALUES (:titulo, :numero, :editorial, :anio, :precio, :leido)');
        $consulta->execute($this->parametros($comic));
        return (int) $this->pdo->lastInsertId();
    }

    // actualizar(Comic $comic): void -> UPDATE preparado de todos los campos del cómic con ese id
    public function actualizar(Comic $comic): void
    {
        $consulta = $this->pdo->prepare(
            'UPDATE comics
             SET titulo = :titulo, numero = :numero, editorial = :editorial, anio = :anio, precio = :precio,
                 leido = :leido
             WHERE id = :id');
        // rowCount() de un UPDATE cuenta las filas CAMBIADAS: sería 0 si se guarda sin cambiar nada, así que no
        // sirve para saber si el cómic existe (eso ya se ha comprobado con buscar() antes de mostrar el formulario)
        $consulta->execute($this->parametros($comic) + ['id' => $comic->id]);
    }

    // borrar(int $id): bool -> DELETE preparado; rowCount() dice si había un cómic con ese id
    public function borrar(int $id): bool
    {
        $consulta = $this->pdo->prepare('DELETE FROM comics WHERE id = :id');
        $consulta->execute(['id' => $id]);
        return $consulta->rowCount() === 1;                 // filas borradas: 1 si existía, 0 si no
    }

    // resumen(): array -> número de cómics, cuántos están leídos y valor total (COUNT y SUM)
    public function resumen(): array
    {
        // SUM de una tabla vacía es NULL: COALESCE lo convierte en 0
        $fila = $this->pdo->query(
            'SELECT COUNT(*) AS comics, COALESCE(SUM(leido), 0) AS leidos, COALESCE(SUM(precio), 0) AS valor
             FROM comics')->fetch();
        return ['comics' => (int) $fila['comics'], 'leidos' => (int) $fila['leidos'], 'valor' => (float) $fila['valor']];
    }
}
