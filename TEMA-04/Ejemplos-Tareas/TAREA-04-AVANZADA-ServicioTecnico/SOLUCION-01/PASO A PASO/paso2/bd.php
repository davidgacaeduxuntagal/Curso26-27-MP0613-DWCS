<?php
/*
 * bd.php — La conexión y las CONSULTAS (lecturas) de la base de datos
 *  Lo que cambia el estado de una reparación no está aquí: está en automata.php, dentro de una transacción.
 */
// incluir config.php
require_once __DIR__ . '/config.php';

// conectar(): PDO -> la conexión se crea UNA sola vez; excepciones, fetch asociativo y preparadas reales; si falla, página de error
function conectar(): PDO
{
    static $pdo = null;                  // una variable static conserva su valor entre llamadas
    if ($pdo === null) {
        $dsn = 'mysql:host=' . DB_HOST . ';port=' . DB_PUERTO . ';dbname=' . DB_NOMBRE . ';charset=utf8mb4';
        try {
            $pdo = new PDO($dsn, DB_USUARIO, DB_CLAVE, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,         // cualquier error lanza PDOException
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,    // fetch() devuelve arrays asociativos
                PDO::ATTR_EMULATE_PREPARES => false,                 // el servidor prepara de verdad las consultas
            ]);
        } catch (PDOException $e) {
            errorFatal('No se puede conectar con la base de datos', $e->getMessage());
        }
    }
    return $pdo;
}

// contadores(): array -> [estado => cuántas reparaciones hay en él] (GROUP BY)
function contadores(): array
{
    $consulta = conectar()->query('SELECT estado, COUNT(*) FROM reparaciones GROUP BY estado');
    return $consulta->fetchAll(PDO::FETCH_KEY_PAIR);           // la 1.ª columna es la clave y la 2.ª el valor
}

// reparaciones(int $estado): array -> el listado, de la más reciente a la más antigua; con $estado > 0, solo las de ese estado
function reparaciones(int $estado = 0): array
{
    $sql = 'SELECT id, cliente, equipo, estado, entrada FROM reparaciones';
    $parametros = [];
    if ($estado > 0) {
        $sql .= ' WHERE estado = :estado';
        $parametros['estado'] = $estado;
    }
    $consulta = conectar()->prepare($sql . ' ORDER BY id DESC');
    $consulta->execute($parametros);
    return $consulta->fetchAll();
}

// TODO: reparacion(int $id): ?array -> la reparación con el "total" de su presupuesto (NULL si aún no lo tiene), o null si no existe

// TODO: piezasDeReparacion(int $id): array -> las piezas del presupuesto: nombre, precio, cantidad y stock actual

// TODO: historial(int $id): array -> las transiciones de la reparación, de la primera a la última

// TODO: catalogo(): array -> todas las piezas [id => fila] con su stock y cuántas unidades "esperan" las reparaciones en ST4
