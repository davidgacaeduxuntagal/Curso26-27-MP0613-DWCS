<?php
/*
 * e03-BD.php
 *  BASES DE DATOS (3): INYECCIÓN SQL Y CONSULTAS PREPARADAS A FONDO
 *  Métodos y constantes: prepare, execute, bindValue, bindParam, PDO::PARAM_INT, ATTR_EMULATE_PREPARES,
 *  filter_var(FILTER_VALIDATE_INT), addcslashes (LIKE), listas IN (?, ?, ?), IS NULL / <=>
 *  (apartado 3 de los apuntes)
 *
 *  Una consulta que mete en el SQL lo que escribe el usuario es la puerta de entrada más conocida para
 *  atacar una web (inyección SQL). Las consultas preparadas la cierran, pero tienen sus reglas: qué se
 *  puede poner en un "?" y qué no, cómo tratar LIMIT, LIKE, IN y NULL.
 *
 *  Necesita la base de datos "proyecto" del tema (datos/proyecto-completo.sql) y MariaDB arrancado.
 *  Lo que se cambia en la base de datos se deshace al final de cada bloque (transacción + rollBack).
 *
 *  Cómo trabajar este fichero:
 *   1. Pon un punto de ruptura en la primera línea de código y ejecuta en modo depuración.
 *   2. Avanza con F10 y observa en el panel VARIABLES cómo cambian las variables.
 *   3. Los comentarios a la derecha indican el resultado esperado.
 */
require_once __DIR__ . '/utilidades.php';

$pdo = conexionEjemplos();                                // sin emulación (ver conectar() en utilidades.php)
$stockDe = 'SELECT unidades, tiendas.nombre AS tienda FROM stocks, tiendas WHERE tienda = tiendas.id AND producto = ';

// ---------------------------------------------------------------------------------------------
// Inyección SQL — Lo que pasa al pegar en el SQL lo que envía el usuario
// ENLACE: https://www.php.net/manual/es/security.database.sql-injection.php
// ENUNCIADO EJEMPLO: el ejercicio resuelto ej3_1_4 de los apuntes hace "... AND producto=$codProd"
//       con $codProd = $_POST['producto']. ¿Y si alguien cambia el value del <select> con F12?
// NOTA: aquí simulamos lo que llegaría en $_POST. Con "1 OR 1=1" la condición se cumple siempre (y
//       además rompe la unión de las dos tablas); con UNION el atacante lee otros datos: el usuario de
//       la base de datos, los nombres de las tablas... y desde ahí, las contraseñas de los clientes.
// ---------------------------------------------------------------------------------------------
titulo('Inyección SQL');
$postNormal = '1';
$filas = $pdo->query($stockDe . $postNormal)->fetchAll();
ver('producto 1: filas', count($filas));                              // 2
$postAtacante = '1 OR 1=1';
$filas = $pdo->query($stockDe . $postAtacante)->fetchAll();
ver('"1 OR 1=1": filas', count($filas));                              // 114 (¡todas las combinaciones de stocks y tiendas!)
$postAtacante = '0 UNION SELECT CURRENT_USER(), DATABASE()';
$filas = $pdo->query($stockDe . $postAtacante)->fetchAll();
ver('con UNION', $filas);                                             // [['unidades' => 'gestor@localhost', 'tienda' => 'proyecto']]

// ---------------------------------------------------------------------------------------------
// prepare + execute — El dato va aparte y nunca se interpreta como SQL
// ENLACE: https://www.php.net/manual/es/pdo.prepare.php
// ENUNCIADO EJEMPLO: la misma consulta del stock, pero preparada.
// NOTA: el valor viaja separado de la sentencia: "1 OR 1=1" es un TEXTO que se compara con la columna.
//       MariaDB convierte ese texto en número para compararlo con una columna INT y se queda con el 1:
//       no hay inyección, pero tampoco tiene sentido aceptarlo. Valida SIEMPRE el tipo antes
//       (filter_var con FILTER_VALIDATE_INT devuelve false si no es un entero).
// ---------------------------------------------------------------------------------------------
titulo('Consulta preparada');
$stock = $pdo->prepare($stockDe . '?');
$stock->execute(['1 OR 1=1']);
ver('"1 OR 1=1" preparada: filas', count($stock->fetchAll()));        // 2 (las del producto 1)
$stock->execute(['0 UNION SELECT CURRENT_USER(), DATABASE()']);
ver('UNION preparada: filas', count($stock->fetchAll()));             // 0
ver('validar "1 OR 1=1"', filter_var('1 OR 1=1', FILTER_VALIDATE_INT)); // false
ver('validar "7"', filter_var('7', FILTER_VALIDATE_INT));             // 7
ver('validar "07"', filter_var('07', FILTER_VALIDATE_INT));           // false
ver('validar "0" con mínimo 1', filter_var('0', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]])); // false

// ---------------------------------------------------------------------------------------------
// Emulación de sentencias preparadas — Por qué la desactivamos
// ENLACE: https://www.php.net/manual/es/pdo.setattribute.php
// ENUNCIADO EJEMPLO: Juan pregunta para qué sirve PDO::ATTR_EMULATE_PREPARES => false en conectar().
// NOTA: por defecto PDO para MySQL/MariaDB EMULA las preparadas: escapa los valores y los pega en el SQL
//       él mismo, y deja ejecutar varias sentencias separadas por ';' en query(). Sin emulación la
//       sentencia se prepara de verdad en el servidor y query() solo acepta una. Para verlo, borramos
//       una familia dentro de una transacción que deshacemos enseguida.
// ---------------------------------------------------------------------------------------------
titulo('Emulación de preparadas');
$dosSentencias = "SELECT COUNT(*) FROM familias WHERE cod = 'X'; DELETE FROM familias WHERE cod = 'TV'";
$conEmulacion = conectar([PDO::ATTR_EMULATE_PREPARES => true]);
$conEmulacion->beginTransaction();
$resultado = $conEmulacion->query($dosSentencias);
$resultado->closeCursor();
ver('con emulación: ¿existe TV?', $conEmulacion->query("SELECT COUNT(*) FROM familias WHERE cod = 'TV'")->fetchColumn()); // 0 (¡se ha ejecutado el DELETE!)
$conEmulacion->rollBack();
$conEmulacion = null;
verError('sin emulación', fn() => $pdo->query($dosSentencias));       // "PDOException: SQLSTATE[42000]: Syntax error or access violation: 1064 You have an error in your SQL syntax; ..."
ver('TV sigue ahí', $pdo->query("SELECT COUNT(*) FROM familias WHERE cod = 'TV'")->fetchColumn()); // 1

// ---------------------------------------------------------------------------------------------
// ? o :nombre — Dos formas de marcar los parámetros
// ENLACE: https://www.php.net/manual/es/pdostatement.execute.php
// ENUNCIADO EJEMPLO: buscar las memorias flash (MEMFLA) de menos de 35 €.
// NOTA: con ? el orden del array importa; con :nombre, no (y se lee mejor cuando hay muchos). En el
//       array de execute los dos puntos son opcionales: ['familia' => ...] también vale. Lo que no se
//       puede es mezclar ? y :nombre en la misma sentencia, ni que falten o sobren parámetros.
// ---------------------------------------------------------------------------------------------
titulo('? y :nombre');
$posicion = $pdo->prepare('SELECT nombre_corto FROM productos WHERE familia = ? AND pvp < ? ORDER BY pvp');
$posicion->execute(['MEMFLA', 35]);
ver('con ?', $posicion->fetchAll(PDO::FETCH_COLUMN));                 // ['KSTMSDHC8GB', 'KSTDT101G2', 'TSSD16GBC10J']
$porNombre = $pdo->prepare('SELECT nombre_corto FROM productos WHERE familia = :familia AND pvp < :maximo ORDER BY pvp');
$porNombre->execute(['maximo' => 35, 'familia' => 'MEMFLA']);
ver('con :nombre (otro orden)', $porNombre->fetchAll(PDO::FETCH_COLUMN)); // ['KSTMSDHC8GB', 'KSTDT101G2', 'TSSD16GBC10J']
verError('falta un parámetro', fn() => $porNombre->execute(['familia' => 'MEMFLA']));          // "PDOException: SQLSTATE[HY093]: Invalid parameter number"
verError('sobra un parámetro', fn() => $porNombre->execute(['familia' => 'MEMFLA', 'maximo' => 35, 'minimo' => 1])); // "PDOException: SQLSTATE[HY093]: Invalid parameter number: parameter was not defined"

// ---------------------------------------------------------------------------------------------
// Un :nombre repetido — Sin emulación no se puede
// ENLACE: https://www.php.net/manual/es/pdo.prepare.php
// ENUNCIADO EJEMPLO: el buscador de la tienda busca el texto en el nombre y en la descripción.
// NOTA: con la emulación desactivada cada marca solo puede aparecer una vez: usa :texto1 y :texto2
//       (con el mismo valor) o ? dos veces.
// ---------------------------------------------------------------------------------------------
titulo(':nombre repetido');
verError('el mismo nombre dos veces', function () use ($pdo) {
    $busqueda = $pdo->prepare('SELECT id FROM productos WHERE nombre LIKE :texto OR descripcion LIKE :texto');
    $busqueda->execute(['texto' => '%Sony%']);
});                                                                   // "PDOException: SQLSTATE[HY093]: Invalid parameter number"
$busqueda = $pdo->prepare('SELECT nombre_corto FROM productos WHERE nombre LIKE :texto1 OR descripcion LIKE :texto2 ORDER BY 1');
$busqueda->execute(['texto1' => '%Sony%', 'texto2' => '%Sony%']);
ver('con dos nombres', $busqueda->fetchAll(PDO::FETCH_COLUMN));        // ['BRAVIA2BX400']

// ---------------------------------------------------------------------------------------------
// LIMIT y OFFSET — Paginar con parámetros
// ENLACE: https://www.php.net/manual/es/pdostatement.bindvalue.php
// ENUNCIADO EJEMPLO: la página 3 del catálogo, de 3 en 3 productos.
// NOTA: execute([...]) envía todos los valores como TEXTO. Sin emulación funciona; CON emulación
//       queda "LIMIT '3'" y es un error de sintaxis (incluso pasando el número 3). La solución que vale
//       siempre: bindValue(..., PDO::PARAM_INT). Ojo: PARAM_INT no valida, convierte: "3abc" pasa a ser 3.
// ---------------------------------------------------------------------------------------------
titulo('LIMIT con parámetros');
$pagina = 3;
$porPagina = 3;
$catalogo = $pdo->prepare('SELECT id FROM productos ORDER BY id LIMIT ? OFFSET ?');
$catalogo->execute([$porPagina, ($pagina - 1) * $porPagina]);
ver('página 3 (sin emulación)', $catalogo->fetchAll(PDO::FETCH_COLUMN)); // [7, 8, 9]
$conEmulacion = conectar([PDO::ATTR_EMULATE_PREPARES => true]);
$catalogoEmulado = $conEmulacion->prepare('SELECT id FROM productos ORDER BY id LIMIT ? OFFSET ?');
verError('con emulación y execute', fn() => $catalogoEmulado->execute([$porPagina, ($pagina - 1) * $porPagina])); // "PDOException: SQLSTATE[42000]: Syntax error or access violation: 1064 ... near ''3' OFFSET '6'' at line 1"
$catalogoEmulado->bindValue(1, $porPagina, PDO::PARAM_INT);
$catalogoEmulado->bindValue(2, ($pagina - 1) * $porPagina, PDO::PARAM_INT);
$catalogoEmulado->execute();
ver('con emulación y PARAM_INT', $catalogoEmulado->fetchAll(PDO::FETCH_COLUMN)); // [7, 8, 9]
$conEmulacion = null;

// ---------------------------------------------------------------------------------------------
// bindParam y bindValue — Por referencia o por valor
// ENLACE: https://www.php.net/manual/es/pdostatement.bindparam.php
// ENUNCIADO EJEMPLO: dar de alta varias familias nuevas con la misma sentencia preparada.
// NOTA: bindParam enlaza la VARIABLE (se lee al hacer execute); bindValue copia el VALOR en ese momento.
//       bindParam no admite un literal ('TABLET') porque necesita una variable. Preparar una vez y
//       ejecutar muchas es más rápido que preparar cada vez.
// ---------------------------------------------------------------------------------------------
titulo('bindParam y bindValue');
$pdo->beginTransaction();
$alta = $pdo->prepare('INSERT INTO familias (cod, nombre) VALUES (:cod, :nombre)');
$alta->bindParam('cod', $codigo);
$alta->bindParam('nombre', $nombre);
foreach (['ALTAV' => 'Altavoces', 'RATON' => 'Ratones'] as $codigo => $nombre) {
    $alta->execute();                                                // usa los valores de ese momento
}
ver('dadas de alta', $pdo->query("SELECT GROUP_CONCAT(cod ORDER BY cod) FROM familias WHERE cod IN ('ALTAV', 'RATON')")->fetchColumn()); // "ALTAV,RATON"
$valor = 'TECLAD';
$alta->bindValue('cod', $valor);
$valor = 'OTRO';                                                      // ya no influye
$alta->bindValue('nombre', 'Teclados');
$alta->execute();
ver('bindValue guardó', $pdo->query("SELECT cod FROM familias WHERE nombre = 'Teclados'")->fetchColumn()); // "TECLAD"
verError('bindParam con un literal', fn() => $alta->bindParam('cod', 'TABLET')); // "Error: PDOStatement::bindParam(): Argument #2 ($var) cannot be passed by reference"
$pdo->rollBack();

// ---------------------------------------------------------------------------------------------
// Lo que NO puede ir en un ? — nombres de columnas, tablas, ASC/DESC
// ENLACE: https://www.php.net/manual/es/pdo.prepare.php
// ENUNCIADO EJEMPLO: el listado se puede ordenar por nombre o por precio pinchando en la cabecera.
// NOTA: un ? es siempre un VALOR. "ORDER BY ?" ordena por un texto constante (es decir, no ordena) y
//       "FROM ?" es un error de sintaxis. La solución: una lista blanca (whitelist) con match que
//       traduce lo que llega a un trozo de SQL fijo, escrito por ti. Nunca pegues el dato recibido.
// ---------------------------------------------------------------------------------------------
titulo('Ordenar con una lista blanca');
$porParametro = $pdo->prepare('SELECT nombre_corto FROM productos ORDER BY ? LIMIT 3');
$porParametro->execute(['pvp']);
ver('ORDER BY ? con "pvp"', $porParametro->fetchAll(PDO::FETCH_COLUMN)); // ['3DSNG', 'ACERAX3950', 'ARCLPMP32GBN'] (no ordena por precio)
function ordenSql(string $columna, string $sentido): string
{
    $sqlColumna = match ($columna) {
        'nombre' => 'nombre',
        'precio' => 'pvp',
        default => 'id',                                              // cualquier otra cosa: el orden por defecto
    };
    $sqlSentido = $sentido === 'desc' ? 'DESC' : 'ASC';
    return "ORDER BY $sqlColumna $sqlSentido";
}

ver('?orden=precio&sentido=desc', ordenSql('precio', 'desc'));        // "ORDER BY pvp DESC"
ver('?orden=pvp; DROP TABLE productos', ordenSql('pvp; DROP TABLE productos', 'asc')); // "ORDER BY id ASC"
$caros = $pdo->query('SELECT nombre_corto FROM productos ' . ordenSql('precio', 'desc') . ' LIMIT 3')->fetchAll(PDO::FETCH_COLUMN);
ver('los tres más caros', $caros);                                    // ['PBELLI810323', 'ACERAX3950', 'PS3320GB']

// ---------------------------------------------------------------------------------------------
// LIKE — Buscar un texto que contiene % o _
// ENLACE: https://mariadb.com/kb/en/like/
// ENUNCIADO EJEMPLO: el buscador recibe "50%" y debería encontrar "Descuento 50% ya", no todo lo que
//       empiece por 50.
// NOTA: en LIKE, % es "cualquier texto" y _ "un carácter cualquiera". La consulta preparada evita la
//       inyección, pero no estos comodines: escápalos con addcslashes($texto, '%_\\') y añade tú los %.
// ---------------------------------------------------------------------------------------------
titulo('LIKE con comodines');
$pdo->beginTransaction();
$pdo->exec("INSERT INTO familias VALUES ('PCT', 'Descuento 50% ya'), ('PCT2', 'Descuento 50 euros'), ('US', 'Con_guion'), ('US2', 'Conxguion')");
$buscarFamilia = $pdo->prepare('SELECT cod FROM familias WHERE nombre LIKE ? ORDER BY cod');
$buscarFamilia->execute(['%50%%']);
ver('"50%" sin escapar', $buscarFamilia->fetchAll(PDO::FETCH_COLUMN)); // ['PCT', 'PCT2']
$buscarFamilia->execute(['%' . addcslashes('50%', '%_\\') . '%']);
ver('"50%" escapado', $buscarFamilia->fetchAll(PDO::FETCH_COLUMN));   // ['PCT']
$buscarFamilia->execute(['%' . addcslashes('n_g', '%_\\') . '%']);
ver('"n_g" escapado', $buscarFamilia->fetchAll(PDO::FETCH_COLUMN));   // ['US']
$pdo->rollBack();

// ---------------------------------------------------------------------------------------------
// IN (?, ?, ?) — Una lista de valores de longitud variable
// ENLACE: https://www.php.net/manual/es/function.array-fill.php
// ENUNCIADO EJEMPLO: el carrito tiene los productos 1, 3 y 5 y hay que leer sus nombres.
// NOTA: un ? vale por UN valor: "IN (?)" con "1,3,5" compara id con el texto '1,3,5', que MariaDB
//       convierte en 1 (solo sale el producto 1, sin ningún error). Genera tantas marcas como
//       elementos. Si la lista está vacía, "IN ()" es un error de sintaxis: compruébalo antes.
// ---------------------------------------------------------------------------------------------
titulo('IN con una lista');
function nombresDe(PDO $pdo, array $ids): array
{
    if ($ids === []) {
        return [];                                                    // "IN ()" sería un error
    }
    $marcas = implode(', ', array_fill(0, count($ids), '?'));         // "?, ?, ?"
    $consulta = $pdo->prepare("SELECT nombre_corto FROM productos WHERE id IN ($marcas) ORDER BY id");
    $consulta->execute(array_values($ids));
    return $consulta->fetchAll(PDO::FETCH_COLUMN);
}

ver('carrito [1, 3, 5]', nombresDe($pdo, [1, 3, 5]));                 // ['3DSNG', 'ARCLPMP32GBN', 'EEEPC1005PXD']
ver('carrito vacío', nombresDe($pdo, []));                            // []

// ---------------------------------------------------------------------------------------------
// NULL — "= ?" con null nunca coincide
// ENLACE: https://mariadb.com/kb/en/null-safe-equal/
// ENUNCIADO EJEMPLO: buscar las tiendas que no tienen teléfono (el formulario envía un campo vacío).
// NOTA: en SQL, NULL = NULL no es verdadero (es NULL): "WHERE tlf = ?" con null no devuelve nada. Usa
//       IS NULL, o el operador <=> de MariaDB/MySQL, que sí compara bien con null.
// ---------------------------------------------------------------------------------------------
titulo('Comparar con NULL');
$telefono = null;
$igual = $pdo->prepare('SELECT COUNT(*) FROM tiendas WHERE tlf = ?');
$igual->execute([$telefono]);
ver('tlf = NULL', $igual->fetchColumn());                             // 0
$seguro = $pdo->prepare('SELECT COUNT(*) FROM tiendas WHERE tlf <=> ?');
$seguro->execute([$telefono]);
ver('tlf <=> NULL', $seguro->fetchColumn());                          // 1
$seguro->execute(['600100100']);
ver('tlf <=> "600100100"', $seguro->fetchColumn());                   // 1
