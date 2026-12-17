<?php
/*
 * e02-BD.php
 *  BASES DE DATOS (2): LEER DATOS
 *  Métodos y constantes: query, foreach sobre PDOStatement, fetch, fetchAll, fetchColumn, fetchObject,
 *  FETCH_ASSOC, FETCH_COLUMN, FETCH_KEY_PAIR, FETCH_GROUP, FETCH_UNIQUE, FETCH_CLASS, FETCH_PROPS_LATE
 *  (apartado 2 de los apuntes)
 *
 *  Casi todas las páginas de una aplicación leen datos: un listado, el detalle de un producto, las
 *  opciones de un <select>, un total. PDO tiene un modo de lectura para cada caso; elegir el adecuado
 *  ahorra bucles y deja el código mucho más claro.
 *
 *  Necesita la base de datos "proyecto" del tema (datos/proyecto-completo.sql) y MariaDB arrancado.
 *
 *  Cómo trabajar este fichero:
 *   1. Pon un punto de ruptura en la primera línea de código y ejecuta en modo depuración.
 *   2. Avanza con F10 y observa en el panel VARIABLES cómo cambian las variables.
 *   3. Los comentarios a la derecha indican el resultado esperado.
 */
require_once __DIR__ . '/utilidades.php';

$pdo = conexionEjemplos();                     // FETCH_ASSOC por defecto (ver conectar() en utilidades.php)

// ---------------------------------------------------------------------------------------------
// foreach sobre un PDOStatement — Recorrer el resultado sin while
// ENLACE: https://www.php.net/manual/es/class.pdostatement.php
// ENUNCIADO EJEMPLO: listar las tiendas de la cadena con su teléfono.
// NOTA: un PDOStatement se puede recorrer con foreach (es Traversable): es lo mismo que el
//       while ($fila = $resultado->fetch()) de los apuntes, pero más corto. Solo se puede recorrer
//       UNA vez: el segundo foreach no da ninguna fila (los datos ya se han leído).
// ---------------------------------------------------------------------------------------------
titulo('foreach sobre el resultado');
$resultado = $pdo->query('SELECT id, nombre, tlf FROM tiendas ORDER BY id');
$lineas = [];
foreach ($resultado as $tienda) {
    $lineas[] = $tienda['nombre'] . ': ' . ($tienda['tlf'] ?? 'sin teléfono');
}
ver('tiendas', $lineas);                       // ['CENTRAL: 600100100', 'SUCURSAL1: 600100200', 'SUCURSAL2: sin teléfono']
$segundaVuelta = 0;
foreach ($resultado as $tienda) {
    $segundaVuelta++;
}
ver('filas en el segundo foreach', $segundaVuelta);                    // 0

// ---------------------------------------------------------------------------------------------
// fetchAll — Todas las filas en un array
// ENLACE: https://www.php.net/manual/es/pdostatement.fetchall.php
// ENUNCIADO EJEMPLO: la tabla de productos más baratos de la portada.
// NOTA: fetchAll guarda todas las filas en memoria: perfecto para listados con LIMIT; para miles de
//       filas, mejor recorrer con foreach (ver el apartado de memoria de ControlEficiencia, tema 3).
//       tabla() de utilidades.php muestra las filas alineadas.
// ---------------------------------------------------------------------------------------------
titulo('fetchAll');
$baratos = $pdo->query('SELECT nombre_corto, pvp FROM productos ORDER BY pvp LIMIT 4')->fetchAll();
ver('cuántos', count($baratos));                                        // 4
ver('el primero', $baratos[0]);                                         // ['nombre_corto' => 'KSTMSDHC8GB', 'pvp' => '10.20']
bloque(tabla($baratos));
// nombre_corto | pvp
// -------------+------
// KSTMSDHC8GB  | 10.20
// KSTDT101G2   | 19.20
// ARCLPMP32GBN | 26.70
// TSSD16GBC10J | 32.60

// ---------------------------------------------------------------------------------------------
// fetch — Una sola fila (y false si no existe)
// ENLACE: https://www.php.net/manual/es/pdostatement.fetch.php
// ENUNCIADO EJEMPLO: detalle.php?id=999 cuando el producto 999 no existe (o lo borraron).
// NOTA: fetch() devuelve false cuando no hay fila; fetchAll() devuelve []. Comprueba SIEMPRE el caso
//       "no encontrado" antes de usar la fila: si no, $fila['nombre'] da un aviso (y un null).
// ---------------------------------------------------------------------------------------------
titulo('fetch: una fila');
$buscar = $pdo->prepare('SELECT id, nombre, pvp FROM productos WHERE id = ?');
$buscar->execute([1]);
ver('producto 1', $buscar->fetch());                                    // ['id' => 1, 'nombre' => 'Nintendo 3DS negro', 'pvp' => '270.00']
$buscar->execute([999]);
$fila = $buscar->fetch();
ver('producto 999', $fila);                                             // false
ver('mensaje', $fila === false ? 'Ese producto no existe' : $fila['nombre']); // "Ese producto no existe"

// ---------------------------------------------------------------------------------------------
// fetchColumn — Un único valor (COUNT, SUM, MAX...)
// ENLACE: https://www.php.net/manual/es/pdostatement.fetchcolumn.php
// ENUNCIADO EJEMPLO: "Tenemos 26 productos" en la cabecera del catálogo.
// NOTA: devuelve la primera columna de la siguiente fila, o false si no hay fila. Ahorra el
//       $fila = fetch(); $total = $fila['COUNT(*)']; (y el nombre raro de la columna).
// ---------------------------------------------------------------------------------------------
titulo('fetchColumn');
$total = $pdo->query('SELECT COUNT(*) FROM productos')->fetchColumn();
ver('número de productos', $total);                                     // 26
$masCaro = $pdo->query('SELECT MAX(pvp) FROM productos')->fetchColumn();
ver('precio más alto', $masCaro);                                       // "761.80"

// ---------------------------------------------------------------------------------------------
// Tipos de las columnas — int de verdad, pero DECIMAL como string
// ENLACE: https://www.php.net/manual/es/migration81.incompatible.php
// ENUNCIADO EJEMPLO: Carlos suma los precios y compara con === y le sale todo raro.
// NOTA: desde PHP 8.1 las columnas INT llegan como int. Las DECIMAL (los precios) llegan como STRING
//       para no perder precisión: "270.00". Para mostrarlas usa number_format; para sumar dinero, mejor
//       hazlo en SQL (SUM) o en céntimos, no con float.
// ---------------------------------------------------------------------------------------------
titulo('Tipos que devuelve PDO');
$tipos = array_map('get_debug_type', $pdo->query('SELECT id, nombre, pvp FROM productos WHERE id = 1')->fetch());
ver('tipos', $tipos);                                                   // ['id' => 'int', 'nombre' => 'string', 'pvp' => 'string']
$precio = $pdo->query('SELECT pvp FROM productos WHERE id = 1')->fetchColumn();
ver('pvp === 270', $precio === 270);                                    // false
ver('mostrado', number_format((float) $precio, 2, ',', '.') . ' €');   // "270,00 €"
$sumaSql = $pdo->query('SELECT SUM(pvp) FROM productos')->fetchColumn();
ver('suma en SQL (exacta)', $sumaSql);                                  // "4745.20"

// ---------------------------------------------------------------------------------------------
// FETCH_COLUMN — Una lista con los valores de una columna
// ENLACE: https://www.php.net/manual/es/pdostatement.fetchall.php
// ENUNCIADO EJEMPLO: comprobar si un nombre corto ya está usado antes de dar de alta un producto.
// ---------------------------------------------------------------------------------------------
titulo('FETCH_COLUMN');
$consolas = $pdo->query("SELECT nombre_corto FROM productos WHERE familia = 'CONSOL' ORDER BY 1")->fetchAll(PDO::FETCH_COLUMN);
ver('consolas', $consolas);                                             // ['3DSNG', 'PS3320GB']
ver('¿está PS3320GB?', in_array('PS3320GB', $consolas, true));          // true

// ---------------------------------------------------------------------------------------------
// FETCH_KEY_PAIR — clave => valor (las opciones de un <select>)
// ENLACE: https://www.php.net/manual/es/pdostatement.fetchall.php
// ENUNCIADO EJEMPLO: el <select> de familias del formulario de alta de la tarea (se ve el nombre y se
//       envía el código).
// NOTA: la consulta debe tener EXACTAMENTE dos columnas: la primera es la clave y la segunda el valor.
// ---------------------------------------------------------------------------------------------
titulo('FETCH_KEY_PAIR');
$familias = $pdo->query('SELECT cod, nombre FROM familias ORDER BY nombre')->fetchAll(PDO::FETCH_KEY_PAIR);
ver('número de familias', count($familias));                           // 15
ver('CONSOL', $familias['CONSOL']);                                     // "Consolas"
$opciones = '';
foreach (array_slice($familias, 0, 2, true) as $codigo => $nombre) {
    $opciones .= '<option value="' . htmlspecialchars($codigo) . '">' . htmlspecialchars($nombre) . '</option>';
}
ver('dos opciones', $opciones);                                         // "<option value="CAMARA">Cámaras digitales</option><option value="CONSOL">Consolas</option>"
verError('con tres columnas', fn() => $pdo->query('SELECT cod, nombre, cod FROM familias')->fetchAll(PDO::FETCH_KEY_PAIR));
// "PDOException: SQLSTATE[HY000]: General error: PDO::FETCH_KEY_PAIR fetch mode requires the result set to contain exactly 2 columns."

// ---------------------------------------------------------------------------------------------
// FETCH_GROUP y FETCH_UNIQUE — Agrupar o indexar por la primera columna
// ENLACE: https://www.php.net/manual/es/pdostatement.fetchall.php
// ENUNCIADO EJEMPLO: el catálogo por familias; y buscar un producto por id sin recorrer el array.
// NOTA: FETCH_GROUP agrupa las filas por el valor de la primera columna (con FETCH_COLUMN, solo el
//       segundo valor). FETCH_UNIQUE usa la primera columna como clave: ideal para [id => fila].
// ---------------------------------------------------------------------------------------------
titulo('FETCH_GROUP y FETCH_UNIQUE');
$porFamilia = $pdo->query("SELECT familia, nombre_corto FROM productos WHERE familia IN ('CONSOL', 'EBOOK') ORDER BY familia, nombre_corto")
    ->fetchAll(PDO::FETCH_GROUP | PDO::FETCH_COLUMN);
ver('por familia', $porFamilia);                                        // ['CONSOL' => ['3DSNG', 'PS3320GB'], 'EBOOK' => ['PAPYRE62GB']]
$porId = $pdo->query('SELECT id, nombre_corto, pvp FROM productos WHERE id <= 3')->fetchAll(PDO::FETCH_UNIQUE);
ver('claves', array_keys($porId));                                      // [1, 2, 3]
ver('el 2', $porId[2]);                                                 // ['nombre_corto' => 'ACERAX3950', 'pvp' => '410.00']

// ---------------------------------------------------------------------------------------------
// FETCH_CLASS — Cada fila, un objeto de tu clase
// ENLACE: https://www.php.net/manual/es/pdostatement.fetchobject.php
// ENUNCIADO EJEMPLO: la tienda trabaja con objetos Producto (tema 3) en lugar de arrays.
// NOTA: PDO rellena las propiedades con las columnas ANTES de llamar al constructor (puede pillar por
//       sorpresa: el constructor podría machacar los datos). Con FETCH_PROPS_LATE se llama primero al
//       constructor. Si la consulta trae una columna que no es propiedad, PHP 8.2 crea una propiedad
//       dinámica y avisa (Deprecated): selecciona solo las columnas de la clase.
// ---------------------------------------------------------------------------------------------
titulo('FETCH_CLASS');
class ProductoLeido
{
    public int $id;
    public string $nombre;
    public string $pvp;
    public string $cuando = '';

    public function __construct()
    {
        $this->cuando = isset($this->nombre) ? 'el constructor ve ya los datos' : 'el constructor va antes';
    }

    public function precioConIva(): float
    {
        return round((float) $this->pvp * 1.21, 2);
    }
}

$producto = $pdo->query('SELECT id, nombre, pvp FROM productos WHERE id = 1')->fetchObject(ProductoLeido::class);
ver('objeto', $producto);                                               // ProductoLeido {id: 1, nombre: 'Nintendo 3DS negro', pvp: '270.00', cuando: 'el constructor ve ya los datos'}
ver('con IVA', $producto->precioConIva());                              // 326.7
$sentencia = $pdo->query('SELECT id, nombre, pvp FROM productos WHERE id = 1');
$sentencia->setFetchMode(PDO::FETCH_CLASS | PDO::FETCH_PROPS_LATE, ProductoLeido::class);
ver('con FETCH_PROPS_LATE', $sentencia->fetch()->cuando);              // "el constructor va antes"
$lista = $pdo->query('SELECT id, nombre, pvp FROM productos ORDER BY id LIMIT 3')->fetchAll(PDO::FETCH_CLASS, ProductoLeido::class);
ver('clase de cada elemento', array_map('get_class', $lista));         // ['ProductoLeido', 'ProductoLeido', 'ProductoLeido']

// ---------------------------------------------------------------------------------------------
// JOIN y GROUP BY — Que lo calcule la base de datos
// ENLACE: https://mariadb.com/kb/en/join-syntax/
// ENUNCIADO EJEMPLO: unidades totales de cada producto sumando todas las tiendas.
// NOTA: es más rápido y más corto sumar en SQL que traer todas las filas de stocks y sumar en PHP.
//       Con JOIN un producto sin stock DESAPARECE del listado; con LEFT JOIN sale con NULL (o con 0 si
//       usas COALESCE). SUM() de una columna INT devuelve un DECIMAL: llega como string ("0").
//       Para verlo damos de alta un producto sin stock dentro de una transacción que
//       deshacemos al final (ver e05-BD.php): la base de datos queda como estaba.
// ---------------------------------------------------------------------------------------------
titulo('JOIN y GROUP BY');
$pdo->beginTransaction();
$pdo->exec("INSERT INTO productos (nombre, nombre_corto, pvp, familia) VALUES ('Producto de prueba', 'PRUEBA', 10, 'CONSOL')");
$conJoin = 'SELECT p.nombre_corto, SUM(s.unidades) AS unidades FROM productos p JOIN stocks s ON s.producto = p.id '
    . "WHERE p.familia = 'CONSOL' GROUP BY p.id ORDER BY p.nombre_corto";
$conLeftJoin = 'SELECT p.nombre_corto, COALESCE(SUM(s.unidades), 0) AS unidades FROM productos p LEFT JOIN stocks s ON s.producto = p.id '
    . "WHERE p.familia = 'CONSOL' GROUP BY p.id ORDER BY p.nombre_corto";
ver('con JOIN', $pdo->query($conJoin)->fetchAll(PDO::FETCH_KEY_PAIR));          // ['3DSNG' => '3', 'PS3320GB' => '1'] (no sale PRUEBA)
ver('con LEFT JOIN', $pdo->query($conLeftJoin)->fetchAll(PDO::FETCH_KEY_PAIR)); // ['3DSNG' => '3', 'PRUEBA' => '0', 'PS3320GB' => '1']
$pdo->rollBack();
ver('PRUEBA tras deshacer', $pdo->query("SELECT COUNT(*) FROM productos WHERE nombre_corto = 'PRUEBA'")->fetchColumn()); // 0
