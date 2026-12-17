<?php
/*
 * ej3_2_5.php — PDO a fondo, paso a paso
 *
 * ENUNCIADO EJEMPLO: con la base de datos "proyecto", repasa lo que más se usa de PDO en una aplicación real:
 * opciones en el constructor, bindParam() frente a bindValue(), LIMIT con PDO::PARAM_INT, los modos de fetch
 * (FETCH_COLUMN, FETCH_KEY_PAIR, FETCH_CLASS, FETCH_BOUND), fetchColumn(), lastInsertId() y rowCount().
 * Todo lo que modifica datos se hace dentro de una transacción que se deshace: la base de datos no cambia.
 *
 * Ejecútalo en la terminal (php ej3_2_5.php) o en el navegador, y mejor aún con el depurador, línea a línea.
 * Los comentarios // indican lo que se obtiene con los datos de datosProyecto.sql.
 *
 * ENLACE: https://www.php.net/manual/es/book.pdo.php
 */
if (PHP_SAPI !== 'cli') {
    header('Content-Type: text/plain; charset=UTF-8');     // en el navegador, que se vea como texto
}

$host   = getenv('DB_HOST') ?: 'localhost';
$puerto = getenv('DB_PUERTO') ?: '3306';                 // en algunos XAMPP el puerto es 3307
$dsn    = "mysql:host=$host;port=$puerto;dbname=proyecto;charset=utf8mb4";

// 1) Conexión con las opciones en el constructor. ENLACE: https://www.php.net/manual/es/pdo.construct.php
$pdo = new PDO($dsn, 'gestor', 'secreto', [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,   // valor por defecto desde PHP 8.0
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,         // fetch() sin argumentos devuelve arrays asociativos
    PDO::ATTR_EMULATE_PREPARES   => false,                    // consultas preparadas reales en el servidor
]);
echo "1) Controladores disponibles: ", implode(', ', PDO::getAvailableDrivers()), PHP_EOL;   // mysql, pgsql, sqlite (en XAMPP)
echo "   Versión del servidor: ", $pdo->getAttribute(PDO::ATTR_SERVER_VERSION), PHP_EOL;      // p. ej. 10.4.32-MariaDB

// 2) bindParam() enlaza la VARIABLE (se lee al ejecutar); bindValue() copia el VALOR en ese momento
//    ENLACE: https://www.php.net/manual/es/pdostatement.bindparam.php
$stmt = $pdo->prepare('SELECT nombre_corto FROM productos WHERE id = :id');
$id = 1;
$stmt->bindParam(':id', $id, PDO::PARAM_INT);
$id = 2;                                                  // cambia la variable DESPUÉS de enlazarla...
$stmt->execute();
echo "2) bindParam: ", $stmt->fetchColumn(), PHP_EOL;    // ACERAX3950 (el producto 2: vale lo que tenga $id al ejecutar)
$id = 1;
$stmt->bindValue(':id', $id, PDO::PARAM_INT);
$id = 2;
$stmt->execute();
echo "   bindValue: ", $stmt->fetchColumn(), PHP_EOL;    // 3DSNG (el producto 1: el valor se copió al enlazar)

// 3) LIMIT y OFFSET con marcadores: hay que enlazarlos como enteros. Con execute(['3']) los valores van como
//    cadenas y, si la emulación de consultas preparadas está activa (la opción por defecto), MySQL recibe
//    LIMIT '3' y da un error de sintaxis. ENLACE: https://www.php.net/manual/es/pdostatement.bindvalue.php
$pagina = $pdo->prepare('SELECT nombre_corto FROM productos ORDER BY id LIMIT :lim OFFSET :off');
$pagina->bindValue(':lim', 3, PDO::PARAM_INT);
$pagina->bindValue(':off', 3, PDO::PARAM_INT);
$pagina->execute();
echo "3) Segunda página de 3: ", implode(', ', $pagina->fetchAll(PDO::FETCH_COLUMN)), PHP_EOL;   // BRAVIA2BX400, EEEPC1005PXD, HPMIN1103120

// 4) FETCH_KEY_PAIR: array clave => valor con las dos columnas de la consulta (ideal para un <select>)
$familias = $pdo->query('SELECT cod, nombre FROM familias ORDER BY cod LIMIT 3')->fetchAll(PDO::FETCH_KEY_PAIR);
echo "4) ", json_encode($familias, JSON_UNESCAPED_UNICODE), PHP_EOL;   // {"CAMARA":"Cámaras digitales","CONSOL":"Consolas","EBOOK":"Libros electrónicos"}

// 5) fetchColumn(): una sola columna de la siguiente fila (perfecto para COUNT, MAX, SUM...)
//    ENLACE: https://www.php.net/manual/es/pdostatement.fetchcolumn.php
$n = $pdo->query('SELECT COUNT(*) FROM productos')->fetchColumn();
echo "5) Productos: $n (", gettype($n), ")", PHP_EOL;   // Productos: 26 (integer): desde PHP 8.1 los enteros llegan como int
$pvp = $pdo->query('SELECT pvp FROM productos WHERE id = 1')->fetchColumn();
echo "   pvp: ", var_export($pvp, true), PHP_EOL;        // '270.00': los DECIMAL llegan como cadena para no perder precisión

// 6) FETCH_CLASS: cada fila se convierte en un objeto de nuestra clase. ENLACE: https://www.php.net/manual/es/pdostatement.setfetchmode.php
class Producto
{
    public int $id;
    public string $nombre_corto;
    public string $pvp;

    public function __construct(private float $iva = 0.21)
    {
    }

    public function precioConIva(): float
    {
        return round((float) $this->pvp * (1 + $this->iva), 2);
    }
}
// FETCH_PROPS_LATE: primero se ejecuta el constructor y después se asignan las columnas (sin él, al revés)
$stmt = $pdo->prepare('SELECT id, nombre_corto, pvp FROM productos WHERE familia = ? ORDER BY pvp');
$stmt->execute(['CONSOL']);
$consolas = $stmt->fetchAll(PDO::FETCH_CLASS | PDO::FETCH_PROPS_LATE, Producto::class, [0.21]);
foreach ($consolas as $c) {
    echo "6) FETCH_CLASS: ", $c::class, " $c->nombre_corto, con IVA ", $c->precioConIva(), " €", PHP_EOL;
}   // Producto 3DSNG, con IVA 326.7 €  /  Producto PS3320GB, con IVA 459.8 €

// 7) bindColumn() + FETCH_BOUND: cada fetch() deja los valores en las variables enlazadas
$stmt = $pdo->query('SELECT producto, unidades FROM stocks WHERE tienda = 3 ORDER BY producto LIMIT 2');
$stmt->bindColumn(1, $producto);
$stmt->bindColumn('unidades', $unidades);
while ($stmt->fetch(PDO::FETCH_BOUND)) {
    echo "7) FETCH_BOUND: producto $producto, unidades: $unidades", PHP_EOL;   // producto 3, unidades: 2 / producto 4, unidades: 1
}

// 8) lastInsertId() y rowCount() dentro de una transacción que se deshace
//    ENLACE: https://www.php.net/manual/es/pdo.lastinsertid.php
$pdo->beginTransaction();
$ins = $pdo->prepare('INSERT INTO tiendas (nombre, tlf) VALUES (:nombre, :tlf)');
$ins->execute([':nombre' => 'SUCURSAL RÚA DO PORTO', ':tlf' => null]);
echo "8) lastInsertId: ", var_export($pdo->lastInsertId(), true), PHP_EOL;
// '4' recién cargados los datos (¡es una cadena!). El contador AUTO_INCREMENT no retrocede con rollBack():
// cada vez que ejecutes el ejemplo saldrá un número mayor, aunque la tienda nunca llegue a guardarse.
$upd = $pdo->prepare('UPDATE stocks SET unidades = unidades + 1 WHERE tienda = ?');
$upd->execute([3]);
echo "   rowCount del UPDATE: ", $upd->rowCount(), PHP_EOL;   // 11 (filas modificadas: los stocks de la tienda 3)
$pdo->rollBack();
echo "   Después de rollBack: ", $pdo->query('SELECT COUNT(*) FROM tiendas')->fetchColumn(), " tiendas", PHP_EOL;   // 3

// 9) PHP 8.4 añade clases propias de cada controlador (Pdo\Mysql, Pdo\Sqlite...) y PDO::connect(), que devuelve
//    directamente un objeto de la clase adecuada. En PHP 8.5 las constantes PDO::MYSQL_ATTR_* pasan a ser
//    Pdo\Mysql::ATTR_* (las antiguas quedan obsoletas). ENLACE: https://www.php.net/manual/es/pdo.connect.php
if (PHP_VERSION_ID >= 80400) {
    $otra = PDO::connect($dsn, 'gestor', 'secreto');
    echo "9) PDO::connect() devuelve un ", $otra::class, PHP_EOL;   // Pdo\Mysql
} else {
    echo "9) PHP ", PHP_VERSION, ": PDO::connect() y Pdo\\Mysql llegan en PHP 8.4", PHP_EOL;
}

$pdo = null;   // cierra la conexión
