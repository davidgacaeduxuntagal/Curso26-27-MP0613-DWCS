<?php
/*
 * bd.php — La conexión y las CONSULTAS (lecturas) de la base de datos
 *  Lo que cambia el estado de una partida no está aquí: está en automata.php, dentro de una transacción.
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

// partidasEnEstado(int $estado): array -> las partidas que están en un estado (las que esperan rival, las que se están jugando), de la más antigua a la más reciente
function partidasEnEstado(int $estado): array
{
    $consulta = conectar()->prepare(
        'SELECT id, jugador_a, jugador_b, puntos_a, puntos_b FROM partidas WHERE estado = :estado ORDER BY id');
    $consulta->execute(['estado' => $estado]);
    return $consulta->fetchAll();
}

// TODO: partida(int $id): ?array -> la fila de la partida (estado y variables de estado), o null si no existe

// TODO: rondas(int $id): array -> las rondas ya resueltas de una partida, en orden

// TODO: clasificacion(): array -> los 10 mejores: jugador, partidas con ganador que ha jugado y cuántas ha ganado (UNION ALL + GROUP BY)
