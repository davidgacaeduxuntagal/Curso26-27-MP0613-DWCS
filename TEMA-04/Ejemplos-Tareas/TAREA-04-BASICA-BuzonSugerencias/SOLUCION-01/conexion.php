<?php
/*
 * conexion.php — La conexión PDO y todas las consultas a la base de datos
 *  index.php no escribe SQL: llama a estas funciones. Todo dato que llega del usuario va en una consulta
 *  preparada, nunca concatenado en el SQL. Los errores de la base de datos llegan como PDOException: las
 *  lecturas los capturan y muestran una página de error clara (el detalle técnico va a error_log).
 */
declare(strict_types=1);

// incluir config.php (datos de conexión) y funciones.php (errorFatal)
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/funciones.php';

// conectar(): PDO -> DSN con puerto y utf8mb4, excepciones, fetch asociativo y preparadas reales; si falla, página de error
function conectar(): PDO
{
    $dsn = 'mysql:host=' . DB_HOST . ';port=' . DB_PUERTO . ';dbname=' . DB_NOMBRE . ';charset=utf8mb4';
    try {
        return new PDO($dsn, DB_USUARIO, DB_CLAVE, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,         // cualquier error lanza una PDOException
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,    // fetch() devuelve arrays asociativos
            PDO::ATTR_EMULATE_PREPARES => false,                 // el servidor prepara de verdad las consultas
        ]);
    } catch (PDOException $e) {
        // el mensaje técnico (servidor parado, usuario o contraseña incorrectos...) va al registro de errores
        // de PHP, no a la página: al usuario solo se le da una explicación clara
        error_log('conectar(): ' . $e->getMessage());
        errorFatal('No se puede conectar con la base de datos del buzón.');
    }
}

// ultimasSugerencias(PDO $pdo, int $limite): array -> las más recientes primero, con el NOMBRE del departamento (JOIN); si falla, página de error
function ultimasSugerencias(PDO $pdo, int $limite): array
{
    try {
        $consulta = $pdo->prepare(
            'SELECT s.id, s.autor, s.texto, s.valoracion, s.fecha, s.votos, d.nombre AS departamento
             FROM sugerencias s
             JOIN departamentos d ON d.codigo = s.departamento
             ORDER BY s.fecha DESC, s.id DESC
             LIMIT :limite');
        // LIMIT necesita un número: con bindValue y PDO::PARAM_INT se envía como entero, no como texto
        $consulta->bindValue(':limite', $limite, PDO::PARAM_INT);
        $consulta->execute();
        return $consulta->fetchAll();
    } catch (PDOException $e) {
        // como en conectar(): el detalle al registro de errores y un mensaje claro al usuario
        error_log('ultimasSugerencias(): ' . $e->getMessage());
        errorFatal('No se pueden leer las sugerencias del buzón.');
    }
}

// departamentos(PDO $pdo): array -> [código => nombre] ordenados por nombre (para el select y para validar); si falla, página de error
function departamentos(PDO $pdo): array
{
    try {
        $consulta = $pdo->query('SELECT codigo, nombre FROM departamentos ORDER BY nombre');
        return $consulta->fetchAll(PDO::FETCH_KEY_PAIR);       // la 1.ª columna es la clave y la 2.ª el valor
    } catch (PDOException $e) {
        error_log('departamentos(): ' . $e->getMessage());
        errorFatal('No se pueden leer los departamentos.');
    }
}

// insertarSugerencia(PDO $pdo, array $sugerencia): int -> INSERT preparado con parámetros con nombre y bindValue con tipo; devuelve el id nuevo
function insertarSugerencia(PDO $pdo, array $sugerencia): int
{
    // la fecha y los votos no se indican: la base de datos pone sus valores por defecto
    // (CURRENT_TIMESTAMP y 0)
    $consulta = $pdo->prepare(
        'INSERT INTO sugerencias (departamento, autor, texto, valoracion)
         VALUES (:departamento, :autor, :texto, :valoracion)');
    $consulta->bindValue(':departamento', $sugerencia['departamento'], PDO::PARAM_STR);
    if ($sugerencia['autor'] === null) {
        $consulta->bindValue(':autor', null, PDO::PARAM_NULL);     // anónima: se guarda NULL, no ''
    } else {
        $consulta->bindValue(':autor', $sugerencia['autor'], PDO::PARAM_STR);
    }
    $consulta->bindValue(':texto', $sugerencia['texto'], PDO::PARAM_STR);
    $consulta->bindValue(':valoracion', $sugerencia['valoracion'], PDO::PARAM_INT);
    $consulta->execute();
    // lastInsertId() devuelve (como texto) el AUTO_INCREMENT que acaba de generar ESTA conexión
    return (int) $pdo->lastInsertId();
}

// votar(PDO $pdo, int $id): bool -> UPDATE votos = votos + 1; true si ha cambiado una fila (rowCount), false si el id no existe
function votar(PDO $pdo, int $id): bool
{
    // la suma la hace la base de datos (votos + 1): así no se pierde ningún voto aunque voten dos a la vez
    $consulta = $pdo->prepare('UPDATE sugerencias SET votos = votos + 1 WHERE id = ?');
    $consulta->execute([$id]);
    return $consulta->rowCount() === 1;                        // filas modificadas: 0 si no hay ninguna con ese id
}

// totalSugerencias(PDO $pdo): int -> cuántas sugerencias hay en el buzón (COUNT y fetchColumn); si falla, página de error
function totalSugerencias(PDO $pdo): int
{
    try {
        return (int) $pdo->query('SELECT COUNT(*) FROM sugerencias')->fetchColumn();
    } catch (PDOException $e) {
        error_log('totalSugerencias(): ' . $e->getMessage());
        errorFatal('No se pueden contar las sugerencias del buzón.');
    }
}
