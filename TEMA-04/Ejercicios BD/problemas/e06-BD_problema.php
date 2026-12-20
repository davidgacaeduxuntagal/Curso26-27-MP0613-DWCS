<?php
/*
 * e06-BD_problema.php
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

// =============================================================================================
// PROBLEMA 2. Tiendas como objetos inmutables
//  Escribe la clase Tienda (readonly: id, nombre y telefono, que puede ser null) con un método estático
//  desdeFila(array $fila): self, y la clase TiendaRepositorio con todas(): array (de Tienda, por id) y
//  buscar(int $id): ?Tienda. Ojo: en la tabla la columna del teléfono se llama tlf.
// =============================================================================================
titulo('Problema 2');
// escribe aquí las clases Tienda y TiendaRepositorio y las pruebas

// =============================================================================================
// PROBLEMA 3. El stock de un producto en TODAS las tiendas
//  Escribe la clase StockRepositorio con porTiendas(int $producto): array [nombre de la tienda => unidades]
//  que incluya TODAS las tiendas (las que no tienen fila de stock, con 0) en orden de id, y
//  total(int $producto): int. Pista: un LEFT JOIN desde tiendas, con la condición del producto en el ON
//  (si la pones en el WHERE, el LEFT JOIN deja de servir: pruébalo).
// =============================================================================================
titulo('Problema 3');
// escribe aquí la clase StockRepositorio y las pruebas

// =============================================================================================
// PROBLEMA 4. Un paginador
//  Escribe la clase Paginador: new Paginador(int $total, int $porPagina, int $paginaPedida) con los métodos
//  pagina() (la pedida, pero entre 1 y la última), paginas() (al menos 1, aunque no haya elementos),
//  offset() (para el OFFSET de SQL), hayAnterior() y haySiguiente(). No usa la base de datos.
// =============================================================================================
titulo('Problema 4');
// escribe aquí la clase Paginador y las pruebas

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
