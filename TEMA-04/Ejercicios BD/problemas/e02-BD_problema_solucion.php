<?php
/*
 * e02-BD_problema_solucion.php
 *  (FICHERO CON LAS SOLUCIONES)
 *  Problemas de: leer datos (fetch, fetchColumn, FETCH_KEY_PAIR, FETCH_GROUP, FETCH_CLASS, tipos, JOIN)
 *  (repasa los ejemplos de ../e02-BD.php)
 *
 *  Resuelve cada problema donde se indica y ejecútalo en modo depuración para comprobarlo.
 *  Necesita la base de datos "proyecto" y MariaDB arrancado.
 */
require_once __DIR__ . '/../utilidades.php';

$pdo = conexionEjemplos();

// =============================================================================================
// PROBLEMA 1. El <select> de familias, con una elegida
//  Escribe selectFamilias(PDO $pdo, string $elegida): string que devuelva el HTML de un
//  <select name="familia"> con una <option value="código"> por familia (ordenadas por nombre) y el
//  atributo selected en la elegida. Todo escapado con htmlspecialchars. Para comprobarlo, cuenta las
//  opciones y busca la que lleva selected.
// =============================================================================================
titulo('Problema 1');
// completa aquí tu solución
// ---- SOLUCIÓN ----
function selectFamilias(PDO $pdo, string $elegida): string
{
    $familias = $pdo->query('SELECT cod, nombre FROM familias ORDER BY nombre')->fetchAll(PDO::FETCH_KEY_PAIR);
    $html = '<select name="familia">';
    foreach ($familias as $codigo => $nombre) {
        $marcada = $codigo === $elegida ? ' selected' : '';
        $html .= '<option value="' . htmlspecialchars($codigo) . '"' . $marcada . '>' . htmlspecialchars($nombre) . '</option>';
    }
    return $html . '</select>';
}

$html = selectFamilias($pdo, 'CONSOL');
ver('opciones', substr_count($html, '<option'));                           // 15
preg_match('/<option value="[^"]*" selected>[^<]*<\/option>/', $html, $elegida);
ver('la elegida', $elegida[0] ?? 'ninguna');                               // "<option value="CONSOL" selected>Consolas</option>"

// =============================================================================================
// PROBLEMA 2. El resumen de una tienda
//  Escribe resumenTienda(PDO $pdo, int $tienda): array que devuelva, con UNA consulta, cuántos productos
//  distintos tiene la tienda y cuántas unidades en total, como enteros: ['productos' => ..., 'unidades' => ...].
//  Una tienda que no existe devuelve ['productos' => 0, 'unidades' => 0] (ojo con el NULL de SUM).
// =============================================================================================
titulo('Problema 2');
// completa aquí tu solución
// ---- SOLUCIÓN ----
function resumenTienda(PDO $pdo, int $tienda): array
{
    $consulta = $pdo->prepare('SELECT COUNT(*) AS productos, COALESCE(SUM(unidades), 0) AS unidades FROM stocks WHERE tienda = ?');
    $consulta->execute([$tienda]);
    $fila = $consulta->fetch(PDO::FETCH_ASSOC);
    return ['productos' => (int) $fila['productos'], 'unidades' => (int) $fila['unidades']];
}

ver('CENTRAL', resumenTienda($pdo, 1));                                    // ['productos' => 10, 'unidades' => 17]
ver('SUCURSAL2', resumenTienda($pdo, 3));                                  // ['productos' => 11, 'unidades' => 18]
ver('tienda 99', resumenTienda($pdo, 99));                                 // ['productos' => 0, 'unidades' => 0]

// =============================================================================================
// PROBLEMA 3. El catálogo por familias
//  Escribe catalogo(PDO $pdo, int $minimo): array que devuelva [nombre de la familia => [nombres cortos]]
//  solo de las familias con al menos $minimo productos, ordenado por el nombre de la familia y, dentro,
//  por nombre corto. Usa un JOIN para tener el nombre de la familia y FETCH_GROUP para agrupar.
// =============================================================================================
titulo('Problema 3');
// completa aquí tu solución
// ---- SOLUCIÓN ----
function catalogo(PDO $pdo, int $minimo): array
{
    $grupos = $pdo->query('SELECT f.nombre, p.nombre_corto FROM productos p JOIN familias f ON f.cod = p.familia '
        . 'ORDER BY f.nombre, p.nombre_corto')->fetchAll(PDO::FETCH_GROUP | PDO::FETCH_COLUMN);
    return array_filter($grupos, fn(array $productos) => count($productos) >= $minimo);
}

ver('familias con 3 o más', catalogo($pdo, 3));                            // (ver salida)
// ['Cámaras digitales' => ['IXUS115HSAZ', 'OPTIOLS1100', 'PWSHTA3100PT'],
//  'Equipos multifunción' => ['PIXMAMP252', 'SMSGCLX3175', 'STYLUSSX515W'],
//  'Memorias flash' => ['KSTDT101G2', 'KSTDTG332GBR', 'KSTMSDHC8GB', 'TSSD16GBC10J'],
//  'Netbooks' => ['EEEPC1005PXD', 'HPMIN1103120', 'SMSN150101LD']]
ver('con 1 o más (cuántas)', count(catalogo($pdo, 1)));                    // 11

// =============================================================================================
// PROBLEMA 4. Encuentra los dos errores
//  Esta función debería devolver el precio de un producto como float, o null si no existe. Tiene dos
//  errores: con un producto que no existe da un aviso, y la comparación del final nunca es true. Escribe
//  precioDe(PDO $pdo, string $nombreCorto): ?float bien hecha y repite las tres pruebas.
//
//      function precioMal(PDO $pdo, string $corto) {
//          $c = $pdo->prepare('SELECT pvp FROM productos WHERE nombre_corto = ?');
//          $c->execute([$corto]);
//          $fila = $c->fetch();
//          return $fila['pvp'];                 // si no existe, $fila es false
//      }
//      precioMal($pdo, '3DSNG') === 270.0       // false: es el string "270.00"
// =============================================================================================
titulo('Problema 4');
// completa aquí tu solución
// ---- SOLUCIÓN ----
function precioDe(PDO $pdo, string $nombreCorto): ?float
{
    $consulta = $pdo->prepare('SELECT pvp FROM productos WHERE nombre_corto = ?');
    $consulta->execute([$nombreCorto]);
    $pvp = $consulta->fetchColumn();
    return $pvp === false ? null : (float) $pvp;
}

ver('3DSNG', precioDe($pdo, '3DSNG'));                                     // 270.0
ver('=== 270.0', precioDe($pdo, '3DSNG') === 270.0);                       // true
ver('NOEXISTE', precioDe($pdo, 'NOEXISTE'));                               // NULL

// =============================================================================================
// PROBLEMA 5. Las tiendas como objetos
//  Escribe la clase Tienda (propiedades públicas id, nombre y tlf, este último puede ser null) con un
//  método telefonoVisible(): string que devuelva el teléfono con el formato "600 100 100" o "sin teléfono".
//  Después, tiendas(PDO $pdo): array que devuelva todas las tiendas como objetos Tienda con FETCH_CLASS.
//  Muestra "NOMBRE: teléfono" de cada una.
// =============================================================================================
titulo('Problema 5');
// escribe aquí la clase Tienda, la función y las pruebas
// ---- SOLUCIÓN ----
class Tienda
{
    public int $id;
    public string $nombre;
    public ?string $tlf;

    public function telefonoVisible(): string
    {
        return $this->tlf === null ? 'sin teléfono' : implode(' ', str_split($this->tlf, 3));
    }
}

function tiendas(PDO $pdo): array
{
    return $pdo->query('SELECT id, nombre, tlf FROM tiendas ORDER BY id')->fetchAll(PDO::FETCH_CLASS, Tienda::class);
}

ver('tiendas', array_map(fn(Tienda $t) => $t->nombre . ': ' . $t->telefonoVisible(), tiendas($pdo))); // ['CENTRAL: 600 100 100', 'SUCURSAL1: 600 100 200', 'SUCURSAL2: sin teléfono']
