<?php
/*
 * src/Conexion.php: la conexión PDO, una sola por petición. Las clases con SQL (Usuario, Stock) heredan de ella.
 */
// TODO: abstract class Conexion: una única conexión PDO en un atributo static (como en la tienda de los apuntes)
    // TODO: protected static pdo(): PDO -> crea la conexión la primera vez (excepciones, FETCH_ASSOC, preparadas reales)
