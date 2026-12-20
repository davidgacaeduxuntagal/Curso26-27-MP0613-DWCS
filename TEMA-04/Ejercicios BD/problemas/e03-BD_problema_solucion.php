<?php
/*
 * e03-BD_problema_solucion.php
 *  (FICHERO CON LAS SOLUCIONES)
 *  Problemas de: inyección SQL y consultas preparadas (validar, LIKE, LIMIT, lista blanca, IN, NULL)
 *  (repasa los ejemplos de ../e03-BD.php)
 *
 *  Resuelve cada problema donde se indica y ejecútalo en modo depuración para comprobarlo.
 *  Necesita la base de datos "proyecto" y MariaDB arrancado.
 */
require_once __DIR__ . '/../utilidades.php';

$pdo = conexionEjemplos();

// =============================================================================================
// PROBLEMA 1. Cerrar la puerta
//  Esta función del ejercicio ej3_1_4 de los apuntes es vulnerable: mira lo que devuelve con lo que envía
//  un atacante. Escribe stockProducto(PDO $pdo, string $recibido): ?array que haga lo mismo de forma
//  segura: si lo recibido no es un entero mayor que 0 devuelve null sin consultar nada; si lo es, usa una
//  consulta preparada y devuelve las filas [tienda => unidades] (FETCH_KEY_PAIR).
// =============================================================================================
titulo('Problema 1');
function stockInseguro(PDO $pdo, string $codProd): array
{
    return $pdo->query('SELECT tiendas.nombre, unidades FROM stocks, tiendas '
        . "WHERE tienda = tiendas.id AND producto = $codProd")->fetchAll(PDO::FETCH_KEY_PAIR);
}

ver('inseguro con "1"', stockInseguro($pdo, '1'));                   // ['CENTRAL' => 2, 'SUCURSAL1' => 1]
ver('inseguro con "0 OR 1=1"', count(stockInseguro($pdo, '0 OR 1=1'))); // 3 (una fila por tienda, de cualquier producto)
// completa aquí tu solución
// ---- SOLUCIÓN ----
function stockProducto(PDO $pdo, string $recibido): ?array
{
    $id = filter_var($recibido, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    if ($id === false) {
        return null;
    }
    $consulta = $pdo->prepare('SELECT tiendas.nombre, unidades FROM stocks JOIN tiendas ON tienda = tiendas.id WHERE producto = ?');
    $consulta->execute([$id]);
    return $consulta->fetchAll(PDO::FETCH_KEY_PAIR);
}

ver('seguro con "1"', stockProducto($pdo, '1'));                           // ['CENTRAL' => 2, 'SUCURSAL1' => 1]
ver('seguro con "0 OR 1=1"', stockProducto($pdo, '0 OR 1=1'));             // NULL
ver('seguro con "-5"', stockProducto($pdo, '-5'));                         // NULL
ver('seguro con "999"', stockProducto($pdo, '999'));                       // []

// =============================================================================================
// PROBLEMA 2. El buscador de la tienda
//  Escribe buscar(PDO $pdo, string $texto, int $maximo): array que devuelva los nombres cortos (ordenados)
//  de los productos cuyo NOMBRE contiene el texto, como mucho $maximo. Los % y _ que escriba el usuario se
//  buscan literalmente. El LIMIT debe funcionar también con una conexión que emula las preparadas
//  (pruébalo con las dos conexiones que se dan).
// =============================================================================================
titulo('Problema 2');
$emulando = conectar([PDO::ATTR_EMULATE_PREPARES => true]);
// completa aquí tu solución
// ---- SOLUCIÓN ----
function buscar(PDO $pdo, string $texto, int $maximo): array
{
    $consulta = $pdo->prepare('SELECT nombre_corto FROM productos WHERE nombre LIKE ? ORDER BY nombre_corto LIMIT ?');
    $consulta->bindValue(1, '%' . addcslashes($texto, '%_\\') . '%');
    $consulta->bindValue(2, $maximo, PDO::PARAM_INT);
    $consulta->execute();
    return $consulta->fetchAll(PDO::FETCH_COLUMN);
}

ver('"kingston", 2', buscar($pdo, 'kingston', 2));                         // ['KSTDT101G2', 'KSTDTG332GBR']
ver('"kingston", 2 (emulando)', buscar($emulando, 'kingston', 2));         // ['KSTDT101G2', 'KSTDTG332GBR']
ver('"GB", 3', buscar($pdo, 'GB', 3));                                     // ['ACERAX3950', 'ARCLPMP32GBN', 'HPMIN1103120']
ver('"%"', buscar($pdo, '%', 10));                                         // []

// =============================================================================================
// PROBLEMA 3. Ordenar sin abrir la puerta
//  Escribe consultaListado(string $campo, string $sentido): string que devuelva el SQL
//  "SELECT id, nombre_corto, pvp FROM productos ORDER BY <columna> <ASC|DESC>". Se puede ordenar por
//  'nombre' (nombre_corto), 'precio' (pvp) o 'familia' (familia y después nombre_corto); cualquier otra
//  cosa ordena por id. El sentido es DESC solo si llega exactamente 'desc'. Ejecuta la consulta de los
//  tres más caros para comprobarla.
// =============================================================================================
titulo('Problema 3');
// completa aquí tu solución
// ---- SOLUCIÓN ----
function consultaListado(string $campo, string $sentido): string
{
    $direccion = $sentido === 'desc' ? 'DESC' : 'ASC';
    $orden = match ($campo) {
        'nombre' => "nombre_corto $direccion",
        'precio' => "pvp $direccion",
        'familia' => "familia $direccion, nombre_corto",
        default => "id $direccion",
    };
    return "SELECT id, nombre_corto, pvp FROM productos ORDER BY $orden";
}

ver('familia', consultaListado('familia', 'asc'));                         // "SELECT id, nombre_corto, pvp FROM productos ORDER BY familia ASC, nombre_corto"
ver('ataque', consultaListado('id; DELETE FROM productos', 'desc'));       // "SELECT id, nombre_corto, pvp FROM productos ORDER BY id DESC"
ver('sentido raro', consultaListado('precio', 'DESC; --'));                // "SELECT id, nombre_corto, pvp FROM productos ORDER BY pvp ASC"
$caros = $pdo->query(consultaListado('precio', 'desc') . ' LIMIT 3')->fetchAll(PDO::FETCH_COLUMN, 1);
ver('los 3 más caros', $caros);                                            // ['PBELLI810323', 'ACERAX3950', 'PS3320GB']

// =============================================================================================
// PROBLEMA 4. Productos de varias familias
//  Escribe deFamilias(PDO $pdo, array $familias): array que devuelva los nombres cortos (ordenados) de los
//  productos de cualquiera de esas familias, con una sola consulta preparada (IN con tantos ? como haga
//  falta). Con la lista vacía devuelve [] sin consultar. Ojo: el array puede venir con claves no
//  consecutivas.
// =============================================================================================
titulo('Problema 4');
$elegidas = [3 => 'CONSOL', 7 => 'EBOOK'];
// completa aquí tu solución
// ---- SOLUCIÓN ----
function deFamilias(PDO $pdo, array $familias): array
{
    if ($familias === []) {
        return [];
    }
    $marcas = implode(', ', array_fill(0, count($familias), '?'));
    $consulta = $pdo->prepare("SELECT nombre_corto FROM productos WHERE familia IN ($marcas) ORDER BY nombre_corto");
    $consulta->execute(array_values($familias));
    return $consulta->fetchAll(PDO::FETCH_COLUMN);
}

ver('CONSOL y EBOOK', deFamilias($pdo, $elegidas));                        // ['3DSNG', 'PAPYRE62GB', 'PS3320GB']
ver('ninguna', deFamilias($pdo, []));                                      // []
ver('una que no existe', deFamilias($pdo, ['NOEXIS']));                    // []

// =============================================================================================
// PROBLEMA 5. Buscar tiendas por teléfono
//  El formulario de búsqueda de tiendas envía el teléfono como texto; si el campo va vacío significa
//  "las que no tienen teléfono". Escribe tiendasPorTelefono(PDO $pdo, string $tlf): array con los nombres
//  de las tiendas que tienen ese teléfono (quitando los espacios: "600 100 100" vale) o, con el campo
//  vacío, las que no tienen. Una sola consulta preparada que sirva para los dos casos.
// =============================================================================================
titulo('Problema 5');
// completa aquí tu solución
// ---- SOLUCIÓN ----
function tiendasPorTelefono(PDO $pdo, string $tlf): array
{
    $limpio = str_replace(' ', '', $tlf);
    $consulta = $pdo->prepare('SELECT nombre FROM tiendas WHERE tlf <=> ? ORDER BY nombre');
    $consulta->execute([$limpio === '' ? null : $limpio]);
    return $consulta->fetchAll(PDO::FETCH_COLUMN);
}

ver('"600 100 100"', tiendasPorTelefono($pdo, '600 100 100'));             // ['CENTRAL']
ver('vacío', tiendasPorTelefono($pdo, ''));                                // ['SUCURSAL2']
ver('"123"', tiendasPorTelefono($pdo, '123'));                             // []
