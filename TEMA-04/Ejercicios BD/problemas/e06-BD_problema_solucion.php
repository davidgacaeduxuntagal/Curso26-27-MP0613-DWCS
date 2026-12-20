<?php
/*
 * e06-BD_problema_solucion.php
 *  (FICHERO CON LAS SOLUCIONES)
 *  Problemas de: organizar el código con clases (repositorios, objetos readonly, paginación)
 *  (repasa los ejemplos de ../e06-BD.php y las clases de ../e06-src)
 *
 *  Resuelve cada problema donde se indica y ejecútalo en modo depuración para comprobarlo.
 *  Necesita la base de datos "proyecto" y MariaDB arrancado.
 */
require_once __DIR__ . '/../utilidades.php';

spl_autoload_register(function (string $clase): void {
    $fichero = __DIR__ . '/../e06-src/' . $clase . '.php';
    if (is_file($fichero)) {
        require $fichero;
    }
});

$pdo = conexionEjemplos();

// =============================================================================================
// PROBLEMA 1. El repositorio de familias
//  Escribe la clase FamiliaRepositorio (recibe el PDO en el constructor) con:
//   - todas(): array [código => nombre] ordenado por nombre,
//   - nombre(string $codigo): ?string (null si no existe),
//   - numeroDeProductos(string $codigo): int.
// =============================================================================================
titulo('Problema 1');
// escribe aquí la clase FamiliaRepositorio y las pruebas
// ---- SOLUCIÓN ----
final class FamiliaRepositorio
{
    public function __construct(private readonly PDO $pdo)
    {
    }

    public function todas(): array
    {
        return $this->pdo->query('SELECT cod, nombre FROM familias ORDER BY nombre')->fetchAll(PDO::FETCH_KEY_PAIR);
    }

    public function nombre(string $codigo): ?string
    {
        $consulta = $this->pdo->prepare('SELECT nombre FROM familias WHERE cod = ?');
        $consulta->execute([$codigo]);
        $nombre = $consulta->fetchColumn();
        return $nombre === false ? null : $nombre;
    }

    public function numeroDeProductos(string $codigo): int
    {
        $consulta = $this->pdo->prepare('SELECT COUNT(*) FROM productos WHERE familia = ?');
        $consulta->execute([$codigo]);
        return (int) $consulta->fetchColumn();
    }
}

$familias = new FamiliaRepositorio($pdo);
ver('cuántas', count($familias->todas()));                                 // 15
ver('MEMFLA', $familias->nombre('MEMFLA'));                                // "Memorias flash"
ver('NOEXIS', $familias->nombre('NOEXIS'));                                // NULL
ver('productos de MEMFLA', $familias->numeroDeProductos('MEMFLA'));        // 4

// =============================================================================================
// PROBLEMA 2. Tiendas como objetos inmutables
//  Escribe la clase Tienda (readonly: id, nombre y telefono, que puede ser null) con un método estático
//  desdeFila(array $fila): self, y la clase TiendaRepositorio con todas(): array (de Tienda, por id) y
//  buscar(int $id): ?Tienda. Ojo: en la tabla la columna del teléfono se llama tlf.
// =============================================================================================
titulo('Problema 2');
// escribe aquí las clases Tienda y TiendaRepositorio y las pruebas
// ---- SOLUCIÓN ----
final class Tienda
{
    public function __construct(
        public readonly int $id,
        public readonly string $nombre,
        public readonly ?string $telefono,
    ) {
    }

    public static function desdeFila(array $fila): self
    {
        return new self((int) $fila['id'], $fila['nombre'], $fila['tlf']);
    }
}

final class TiendaRepositorio
{
    public function __construct(private readonly PDO $pdo)
    {
    }

    public function todas(): array
    {
        $filas = $this->pdo->query('SELECT id, nombre, tlf FROM tiendas ORDER BY id')->fetchAll(PDO::FETCH_ASSOC);
        return array_map([Tienda::class, 'desdeFila'], $filas);
    }

    public function buscar(int $id): ?Tienda
    {
        $consulta = $this->pdo->prepare('SELECT id, nombre, tlf FROM tiendas WHERE id = ?');
        $consulta->execute([$id]);
        $fila = $consulta->fetch(PDO::FETCH_ASSOC);
        return $fila === false ? null : Tienda::desdeFila($fila);
    }
}

$tiendas = new TiendaRepositorio($pdo);
ver('nombres', array_map(fn(Tienda $t) => $t->nombre, $tiendas->todas())); // ['CENTRAL', 'SUCURSAL1', 'SUCURSAL2']
ver('la 3', $tiendas->buscar(3));                                          // Tienda {id: 3, nombre: 'SUCURSAL2', telefono: NULL}
ver('la 9', $tiendas->buscar(9));                                          // NULL

// =============================================================================================
// PROBLEMA 3. El stock de un producto en TODAS las tiendas
//  Escribe la clase StockRepositorio con porTiendas(int $producto): array [nombre de la tienda => unidades]
//  que incluya TODAS las tiendas (las que no tienen fila de stock, con 0) en orden de id, y
//  total(int $producto): int. Pista: un LEFT JOIN desde tiendas, con la condición del producto en el ON
//  (si la pones en el WHERE, el LEFT JOIN deja de servir: pruébalo).
// =============================================================================================
titulo('Problema 3');
// escribe aquí la clase StockRepositorio y las pruebas
// ---- SOLUCIÓN ----
final class StockRepositorio
{
    public function __construct(private readonly PDO $pdo)
    {
    }

    public function porTiendas(int $producto): array
    {
        $consulta = $this->pdo->prepare('SELECT t.nombre, COALESCE(s.unidades, 0) FROM tiendas t '
            . 'LEFT JOIN stocks s ON s.tienda = t.id AND s.producto = ? ORDER BY t.id');
        $consulta->execute([$producto]);
        return array_map('intval', $consulta->fetchAll(PDO::FETCH_KEY_PAIR));
    }

    public function total(int $producto): int
    {
        return array_sum($this->porTiendas($producto));
    }
}

$stock = new StockRepositorio($pdo);
ver('consola (1)', $stock->porTiendas(1));                                 // ['CENTRAL' => 2, 'SUCURSAL1' => 1, 'SUCURSAL2' => 0]
ver('total de la consola', $stock->total(1));                              // 3
ver('producto 999', $stock->porTiendas(999));                              // ['CENTRAL' => 0, 'SUCURSAL1' => 0, 'SUCURSAL2' => 0]

// =============================================================================================
// PROBLEMA 4. Un paginador
//  Escribe la clase Paginador: new Paginador(int $total, int $porPagina, int $paginaPedida) con los métodos
//  pagina() (la pedida, pero entre 1 y la última), paginas() (al menos 1, aunque no haya elementos),
//  offset() (para el OFFSET de SQL), hayAnterior() y haySiguiente(). No usa la base de datos.
// =============================================================================================
titulo('Problema 4');
// escribe aquí la clase Paginador y las pruebas
// ---- SOLUCIÓN ----
final class Paginador
{
    private int $paginas;
    private int $pagina;

    public function __construct(int $total, private readonly int $porPagina, int $paginaPedida)
    {
        $this->paginas = max(1, (int) ceil(max(0, $total) / max(1, $porPagina)));
        $this->pagina = min(max(1, $paginaPedida), $this->paginas);
    }

    public function pagina(): int
    {
        return $this->pagina;
    }

    public function paginas(): int
    {
        return $this->paginas;
    }

    public function offset(): int
    {
        return ($this->pagina - 1) * $this->porPagina;
    }

    public function hayAnterior(): bool
    {
        return $this->pagina > 1;
    }

    public function haySiguiente(): bool
    {
        return $this->pagina < $this->paginas;
    }
}

$resumen = fn(Paginador $p) => [$p->pagina(), $p->paginas(), $p->offset(), $p->hayAnterior(), $p->haySiguiente()];
ver('26 de 5 en 5, página 2', $resumen(new Paginador(26, 5, 2)));          // [2, 6, 5, true, true]
ver('26 de 5 en 5, página 99', $resumen(new Paginador(26, 5, 99)));        // [6, 6, 25, true, false]
ver('0 elementos, página 3', $resumen(new Paginador(0, 5, 3)));            // [1, 1, 0, false, false]
ver('página -4', $resumen(new Paginador(26, 5, -4)));                      // [1, 6, 0, false, true]

// =============================================================================================
// PROBLEMA 5. Exportar el catálogo a CSV página a página
//  Con el ProductoRepositorio de e06-src, escribe exportarCsv(ProductoRepositorio $repo, int $porPagina):
//  string que recorra TODAS las páginas (ordenadas por código) hasta que una venga vacía y devuelva un CSV
//  con la cabecera "id;nombre_corto;pvp" y una línea por producto (el precio con coma decimal: 270,00).
//  Así no se cargan todos los productos a la vez en memoria.
// =============================================================================================
titulo('Problema 5');
$repositorio = new ProductoRepositorio($pdo);
// completa aquí tu solución
// ---- SOLUCIÓN ----
function exportarCsv(ProductoRepositorio $repo, int $porPagina): string
{
    $lineas = ['id;nombre_corto;pvp'];
    for ($pagina = 1; ($lista = $repo->pagina($pagina, $porPagina, '', 'codigo')) !== []; $pagina++) {
        foreach ($lista as $producto) {
            $lineas[] = $producto->id . ';' . $producto->nombreCorto . ';' . number_format((float) $producto->pvp, 2, ',', '');
        }
    }
    return implode("\n", $lineas);
}

$csv = exportarCsv($repositorio, 10);
$lineasCsv = explode("\n", $csv);
ver('líneas', count($lineasCsv));                                          // 27
ver('primeras', array_slice($lineasCsv, 0, 3));                            // ['id;nombre_corto;pvp', '1;3DSNG;270,00', '2;ACERAX3950;410,00']
ver('última', end($lineasCsv));                                            // "26;ZENMP48GB300;58,90"
