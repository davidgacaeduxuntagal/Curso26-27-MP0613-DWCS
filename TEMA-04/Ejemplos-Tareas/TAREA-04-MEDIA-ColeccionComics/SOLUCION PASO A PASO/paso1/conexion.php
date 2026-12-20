<?php
/*
 * conexion.php — La conexión con la base de datos (PDO)
 *  conectar() crea la conexión una sola vez y la devuelve siempre que se pide. Si algo falla, el usuario ve un
 *  mensaje claro (errorFatal) y el detalle técnico se guarda en el registro de errores de PHP (error_log).
 */
// TODO: incluir config.php (datos de conexión)

// TODO: errorFatal(string $mensaje): never -> página de error sencilla, SIN detalles técnicos, y terminar

// TODO: conectar(): PDO -> una sola conexión (static) con excepciones, fetch asociativo y preparadas reales

// TODO: último recurso: una excepción que nadie captura muestra un mensaje claro en lugar del error técnico
