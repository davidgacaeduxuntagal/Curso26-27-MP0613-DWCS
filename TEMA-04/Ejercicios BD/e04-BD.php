<?php
/*
 * e04-BD.php
 *  BASES DE DATOS (4): ESCRIBIR DATOS Y TRATAR LOS ERRORES DE INTEGRIDAD
 *  Métodos: exec, prepare/execute, lastInsertId, rowCount, errorInfo, PDO::MYSQL_ATTR_FOUND_ROWS,
 *  INSERT ... ON DUPLICATE KEY UPDATE, ON DELETE CASCADE, filter_var
 *  (apartado 4 de los apuntes)
 *
 *  Dar de alta, modificar y borrar es la otra mitad de un CRUD (la tarea del tema). Aquí verás qué
 *  devuelve cada operación, por qué rowCount() a veces dice 0 sin que haya error y cómo convertir los
 *  errores de la base de datos (clave repetida, familia que no existe...) en mensajes para el usuario.
 *
 *  Necesita la base de datos "proyecto" del tema (datos/proyecto-completo.sql) y MariaDB arrancado.
 *  TODO el fichero trabaja dentro de una transacción que se deshace en la última línea: la base de datos
 *  queda como estaba (las transacciones se explican en e05-BD.php).
 *
 *  Cómo trabajar este fichero:
 *   1. Pon un punto de ruptura en la primera línea de código y ejecuta en modo depuración.
 *   2. Avanza con F10 y observa en el panel VARIABLES cómo cambian las variables.
 *   3. Los comentarios a la derecha indican el resultado esperado.
 */
require_once __DIR__ . '/utilidades.php';

$pdo = conexionEjemplos();
$pdo->beginTransaction();                      // se deshace todo al final (rollBack)

// ---------------------------------------------------------------------------------------------
// INSERT y lastInsertId — El id que ha puesto AUTO_INCREMENT
// ENLACE: https://www.php.net/manual/es/pdo.lastinsertid.php
// ENUNCIADO EJEMPLO: tras dar de alta un producto, crear.php redirige a detalle.php?id=<el nuevo id>.
// NOTA: lastInsertId() devuelve un STRING (conviértelo con (int)). Es el último id de ESTA conexión: no
//       lo mezclan los inserts que hagan a la vez otros usuarios. Si se deshace o se borra la fila, el
//       número NO se reutiliza: los id pueden tener huecos y no hay que intentar "rellenarlos".
// ---------------------------------------------------------------------------------------------
titulo('INSERT y lastInsertId');
$alta = $pdo->prepare('INSERT INTO productos (nombre, nombre_corto, descripcion, pvp, familia) VALUES (?, ?, ?, ?, ?)');
$alta->execute(['Ratón inalámbrico', 'RATONW', null, '12.95', 'ORDENA']);
$id = $pdo->lastInsertId();
ver('tipo de lastInsertId', get_debug_type($id));                     // "string"
ver('¿mayor que el último del material (26)?', (int) $id > 26);       // true (el número exacto depende de las veces que se haya ejecutado)
ver('filas insertadas', $alta->rowCount());                           // 1
$pdo->exec('DELETE FROM productos WHERE id = ' . (int) $id);
$alta->execute(['Teclado', 'TECLADO', null, '19.90', 'ORDENA']);
ver('el siguiente id no reutiliza el borrado', (int) $pdo->lastInsertId() === (int) $id + 1); // true

// ---------------------------------------------------------------------------------------------
// UPDATE y rowCount — Filas CAMBIADAS, no filas encontradas
// ENLACE: https://www.php.net/manual/es/pdostatement.rowcount.php
// ENUNCIADO EJEMPLO: en update.php el usuario pulsa "Guardar" sin cambiar nada.
// NOTA: MariaDB/MySQL cuenta solo las filas que han cambiado de verdad: guardar los mismos datos da 0.
//       Así que "rowCount() === 0" NO significa "ese producto no existe". Si necesitas las filas
//       encontradas, conecta con PDO::MYSQL_ATTR_FOUND_ROWS => true (o comprueba antes con un SELECT).
// ---------------------------------------------------------------------------------------------
titulo('UPDATE y rowCount');
$cambiarPrecio = $pdo->prepare('UPDATE productos SET pvp = ? WHERE id = ?');
$cambiarPrecio->execute(['275.00', 1]);
ver('precio nuevo', $cambiarPrecio->rowCount());                      // 1
$cambiarPrecio->execute(['275.00', 1]);
ver('el mismo precio otra vez', $cambiarPrecio->rowCount());          // 0 (no ha cambiado nada, pero el producto existe)
$cambiarPrecio->execute(['275.00', 999]);
ver('un producto que no existe', $cambiarPrecio->rowCount());         // 0 (no se distingue del caso anterior)
$otraConexion = conectar([PDO::MYSQL_ATTR_FOUND_ROWS => true]);
$otraConexion->beginTransaction();
$encontradas = $otraConexion->prepare('UPDATE productos SET pvp = pvp WHERE id = ?');
$encontradas->execute([4]);                                           // (el 1 está bloqueado por nuestra transacción, ver e05-BD.php)
ver('con MYSQL_ATTR_FOUND_ROWS', $encontradas->rowCount());           // 1 (encontrada, aunque no cambie)
$otraConexion->rollBack();
$otraConexion = null;

// ---------------------------------------------------------------------------------------------
// DELETE y ON DELETE CASCADE — Borrar también lo que depende
// ENLACE: https://mariadb.com/kb/en/foreign-keys/
// ENUNCIADO EJEMPLO: borrar.php elimina un producto que tiene unidades en varias tiendas.
// NOTA: la tabla stocks se creó con ON DELETE CASCADE: al borrar el producto, la base de datos borra
//       también sus filas de stocks. rowCount() solo cuenta las de productos. Es cómodo pero peligroso:
//       pide confirmación antes de borrar (ver e08-BD.php).
// ---------------------------------------------------------------------------------------------
titulo('DELETE en cascada');
$stockDelProducto = $pdo->prepare('SELECT COUNT(*) FROM stocks WHERE producto = ?');
$stockDelProducto->execute([3]);
ver('filas de stocks del producto 3', $stockDelProducto->fetchColumn()); // 2
$borrar = $pdo->prepare('DELETE FROM productos WHERE id = ?');
$borrar->execute([3]);
ver('productos borrados', $borrar->rowCount());                       // 1
$stockDelProducto->execute([3]);
ver('filas de stocks después', $stockDelProducto->fetchColumn());     // 0
$borrar->execute([3]);
ver('borrarlo otra vez', $borrar->rowCount());                        // 0 (ya no existe)

// ---------------------------------------------------------------------------------------------
// Errores de integridad — Qué dice la base de datos
// ENLACE: https://mariadb.com/kb/en/mariadb-error-codes/
// ENUNCIADO EJEMPLO: el formulario de alta envía un nombre corto que ya existe o una familia borrada.
// NOTA: errorInfo es un array [SQLSTATE, código de MariaDB, mensaje]. El código (posición 1) es el que
//       distingue el problema: varios comparten el SQLSTATE 23000.
// ---------------------------------------------------------------------------------------------
titulo('Errores de integridad');
function errorDe(PDO $pdo, string $sql): string
{
    try {
        $pdo->exec($sql);
        return 'sin error';
    } catch (PDOException $e) {
        return $e->errorInfo[0] . ' / ' . $e->errorInfo[1];
    }
}

ver('nombre_corto repetido', errorDe($pdo, "INSERT INTO productos (nombre, nombre_corto, pvp, familia) VALUES ('x', '3DSNG', 1, 'CONSOL')")); // "23000 / 1062"
ver('familia que no existe', errorDe($pdo, "INSERT INTO productos (nombre, nombre_corto, pvp, familia) VALUES ('x', 'NUEVO1', 1, 'NOEXIS')")); // "23000 / 1452"
ver('campo obligatorio a NULL', errorDe($pdo, "INSERT INTO familias (cod, nombre) VALUES ('ZZ', NULL)")); // "23000 / 1048"
ver('texto demasiado largo', errorDe($pdo, "INSERT INTO familias (cod, nombre) VALUES ('DEMASIADO', 'x')")); // "22001 / 1406"
ver('unidades negativas', errorDe($pdo, 'UPDATE stocks SET unidades = -1 WHERE producto = 1 AND tienda = 1')); // "22003 / 1264"
ver('restar más de las que hay', errorDe($pdo, 'UPDATE stocks SET unidades = unidades - 100 WHERE producto = 1 AND tienda = 1')); // "22003 / 1690"

// ---------------------------------------------------------------------------------------------
// getCode() — Al ejecutar es un STRING con el SQLSTATE
// ENLACE: https://www.php.net/manual/es/class.pdoexception.php
// ENUNCIADO EJEMPLO: Carlos escribe if ($e->getCode() == 1062) y nunca entra en el if.
// NOTA: al CONECTAR getCode() da el número de MariaDB (int, ver e01-BD.php); al EJECUTAR una sentencia da
//       el SQLSTATE ("23000", un string). Para saber si es una clave repetida usa $e->errorInfo[1].
// ---------------------------------------------------------------------------------------------
titulo('getCode() y errorInfo');
try {
    $pdo->exec("INSERT INTO familias (cod, nombre) VALUES ('CONSOL', 'Repetida')");
} catch (PDOException $e) {
    ver('getCode()', $e->getCode());                                    // "23000"
    ver('getCode() == 1062', $e->getCode() == 1062);                    // false
    ver('errorInfo[1]', $e->errorInfo[1]);                              // 1062
    ver('errorInfo[2]', $e->errorInfo[2]);                              // "Duplicate entry 'CONSOL' for key 'PRIMARY'"
}

// ---------------------------------------------------------------------------------------------
// Del error al mensaje — Lo que se le dice al usuario
// ENLACE: https://www.php.net/manual/es/control-structures.match.php
// ENUNCIADO EJEMPLO: crear.php muestra "Ya existe un producto con ese nombre corto" junto al campo.
// NOTA: los errores previstos (clave repetida, referencia que no existe) se traducen a un mensaje
//       claro; los imprevistos se registran y se relanzan (no hay que esconderlos).
// ---------------------------------------------------------------------------------------------
titulo('Mensajes para el usuario');
function mensajeIntegridad(PDOException $e): string
{
    return match ($e->errorInfo[1] ?? null) {
        1062 => 'Ya existe un registro con ese valor (tiene que ser único).',
        1452 => 'Has elegido una opción que no existe (quizá se acaba de borrar).',
        1048 => 'Falta un dato obligatorio.',
        1406 => 'Algún texto es demasiado largo.',
        1264, 1690 => 'Algún número está fuera del rango permitido.',
        default => throw $e,                                          // imprevisto: que lo trate quien llamó
    };
}

$intentos = [
    "INSERT INTO productos (nombre, nombre_corto, pvp, familia) VALUES ('x', '3DSNG', 1, 'CONSOL')",
    "INSERT INTO productos (nombre, nombre_corto, pvp, familia) VALUES ('x', 'NUEVO1', 1, 'NOEXIS')",
];
foreach ($intentos as $numero => $sql) {
    try {
        $pdo->exec($sql);
    } catch (PDOException $e) {
        ver("intento $numero", mensajeIntegridad($e));
    }
}
// intento 0 => "Ya existe un registro con ese valor (tiene que ser único)."
// intento 1 => "Has elegido una opción que no existe (quizá se acaba de borrar)."
verError('un error imprevisto', function () use ($pdo) {
    try {
        $pdo->exec('SELECT * FROM tabla_que_no_existe');
    } catch (PDOException $e) {
        mensajeIntegridad($e);
    }
});                                                                   // "PDOException: SQLSTATE[42S02]: Base table or view not found: 1146 Table 'proyecto.tabla_que_no_existe' doesn't exist"

// ---------------------------------------------------------------------------------------------
// Validar en PHP ANTES de guardar
// ENLACE: https://www.php.net/manual/es/filter.filters.validate.php
// ENUNCIADO EJEMPLO: el formulario de alta de productos de la tarea.
// NOTA: las restricciones de la base de datos son la última barrera, no la primera: valida antes en PHP
//       para dar todos los errores a la vez y junto a cada campo. Las dos cosas hacen falta: la base de
//       datos protege también de lo que no se te haya ocurrido validar (y de otros programas).
// ---------------------------------------------------------------------------------------------
titulo('Validar antes de guardar');
function erroresProducto(array $datos, array $familias): array
{
    $errores = [];
    $nombre = trim($datos['nombre'] ?? '');
    $corto = trim($datos['nombre_corto'] ?? '');
    if ($nombre === '' || mb_strlen($nombre) > 200) {
        $errores['nombre'] = 'El nombre es obligatorio (máximo 200 caracteres).';
    }
    if ($corto === '' || mb_strlen($corto) > 50) {
        $errores['nombre_corto'] = 'El nombre corto es obligatorio (máximo 50 caracteres).';
    }
    $pvp = filter_var($datos['pvp'] ?? '', FILTER_VALIDATE_FLOAT);
    if ($pvp === false || $pvp <= 0 || $pvp >= 100000000) {
        $errores['pvp'] = 'El precio debe ser un número mayor que 0.';
    }
    if (!array_key_exists($datos['familia'] ?? '', $familias)) {
        $errores['familia'] = 'Elige una familia de la lista.';
    }
    return $errores;
}

$familias = $pdo->query('SELECT cod, nombre FROM familias')->fetchAll(PDO::FETCH_KEY_PAIR);
$correcto = ['nombre' => 'Monitor 24"', 'nombre_corto' => 'MON24', 'pvp' => '149.90', 'familia' => 'ORDENA'];
$conErrores = ['nombre' => '  ', 'nombre_corto' => 'MON24', 'pvp' => 'gratis', 'familia' => 'MONITO'];
ver('datos correctos', erroresProducto($correcto, $familias));         // []
ver('datos con errores', erroresProducto($conErrores, $familias));     // ['nombre' => 'El nombre es obligatorio (máximo 200 caracteres).', 'pvp' => 'El precio debe ser un número mayor que 0.', 'familia' => 'Elige una familia de la lista.']

// ---------------------------------------------------------------------------------------------
// INSERT ... ON DUPLICATE KEY UPDATE — Insertar o, si ya existe, actualizar
// ENLACE: https://mariadb.com/kb/en/insert-on-duplicate-key-update/
// ENUNCIADO EJEMPLO: llega un pedido del proveedor: sumar unidades a la tienda, tenga ya fila o no.
// NOTA: evita el "SELECT para ver si existe y luego INSERT o UPDATE" (dos consultas y un hueco en el que
//       otro usuario puede adelantarse). rowCount(): 1 si insertó, 2 si actualizó, 0 si no cambió nada.
// ---------------------------------------------------------------------------------------------
titulo('Insertar o actualizar');
$recibir = $pdo->prepare('INSERT INTO stocks (producto, tienda, unidades) VALUES (?, ?, ?) '
    . 'ON DUPLICATE KEY UPDATE unidades = unidades + VALUES(unidades)');
$recibir->execute([1, 3, 5]);
ver('producto 1 en SUCURSAL2 (no tenía)', $recibir->rowCount());      // 1
$recibir->execute([1, 3, 2]);
ver('otra entrega a la misma tienda', $recibir->rowCount());           // 2
$recibir->execute([1, 3, 0]);
ver('una entrega de 0 unidades', $recibir->rowCount());                // 0
ver('unidades ahora', $pdo->query('SELECT unidades FROM stocks WHERE producto = 1 AND tienda = 3')->fetchColumn()); // 7

// ---------------------------------------------------------------------------------------------
// Deshacer todo
// ---------------------------------------------------------------------------------------------
titulo('Deshacer');
$pdo->rollBack();
ver('productos', $pdo->query('SELECT COUNT(*) FROM productos')->fetchColumn());                         // 26
ver('stock de 1 en SUCURSAL2', $pdo->query('SELECT COUNT(*) FROM stocks WHERE producto = 1 AND tienda = 3')->fetchColumn()); // 0
ver('precio del producto 1', $pdo->query('SELECT pvp FROM productos WHERE id = 1')->fetchColumn());     // "270.00"
