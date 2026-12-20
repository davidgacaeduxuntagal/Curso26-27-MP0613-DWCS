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
    // TODO: POR_PAGINA: cómics en cada página del listado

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

    // TODO: editoriales(): array -> [id => nombre] ordenadas por nombre (FETCH_KEY_PAIR), para los desplegables

    // TODO: contar(?int $editorial): int -> cuántos cómics hay (de esa editorial, o de todas si es null)

    // TODO: todos(int $pagina, string $orden, ?int $editorial): array -> los cómics de UNA página, con el filtro y el orden pedidos
    public function todos(int $pagina, string $orden, ?int $editorial): array
    {
        // provisional: todos los cómics, ordenados por título (todavía sin páginas, sin filtro y sin elegir el orden)
        $consulta = $this->pdo->query(self::SELECT . ' ORDER BY c.titulo, c.numero');
        return $this->comoComics($consulta);
    }

    // TODO: buscar(int $id): ?Comic -> el cómic con ese id, o null si no existe

    // TODO: parametros(Comic $comic): array -> los valores para los marcadores del INSERT y del UPDATE

    // TODO: crear(Comic $comic): int -> INSERT preparado; devuelve el id nuevo. Un cómic repetido lanza PDOException (1062)

    // TODO: actualizar(Comic $comic): void -> UPDATE preparado de todos los campos del cómic con ese id

    // TODO: borrar(int $id): bool -> DELETE preparado; rowCount() dice si había un cómic con ese id

    // TODO: resumen(): array -> número de cómics, cuántos están leídos y valor total (COUNT y SUM)
}
