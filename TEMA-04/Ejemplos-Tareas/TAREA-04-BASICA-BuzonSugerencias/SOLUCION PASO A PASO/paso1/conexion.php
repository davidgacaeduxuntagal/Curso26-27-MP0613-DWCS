<?php
/*
 * conexion.php — La conexión PDO y todas las consultas a la base de datos
 *  index.php no escribe SQL: llama a estas funciones. Todo dato que llega del usuario va en una consulta
 *  preparada, nunca concatenado en el SQL. Los errores de la base de datos llegan como PDOException: las
 *  lecturas los capturan y muestran una página de error clara (el detalle técnico va a error_log).
 */

// TODO: incluir config.php (datos de conexión) y funciones.php (errorFatal)

// TODO: conectar(): PDO -> DSN con puerto y utf8mb4, excepciones, fetch asociativo y preparadas reales; si falla, página de error

// TODO: ultimasSugerencias(PDO $pdo, int $limite): array -> las más recientes primero, con el NOMBRE del departamento (JOIN); si falla, página de error

// TODO: departamentos(PDO $pdo): array -> [código => nombre] ordenados por nombre (para el select y para validar); si falla, página de error

// TODO: insertarSugerencia(PDO $pdo, array $sugerencia): int -> INSERT preparado con parámetros con nombre y bindValue con tipo; devuelve el id nuevo

// TODO: votar(PDO $pdo, int $id): bool -> UPDATE votos = votos + 1; true si ha cambiado una fila (rowCount), false si el id no existe

// TODO: totalSugerencias(PDO $pdo): int -> cuántas sugerencias hay en el buzón (COUNT y fetchColumn); si falla, página de error
