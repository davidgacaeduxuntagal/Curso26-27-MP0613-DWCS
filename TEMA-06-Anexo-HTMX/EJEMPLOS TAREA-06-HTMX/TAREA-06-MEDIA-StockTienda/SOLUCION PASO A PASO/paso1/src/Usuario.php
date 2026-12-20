<?php
/*
 * src/Usuario.php: un usuario de la aplicación (tabla usuarios) y las consultas para buscarlo.
 */
// TODO: final class Usuario extends Conexion: propiedades readonly id, usuario, nombre y rol (y el hash, privado)
    // TODO: public static buscarPorNombre(string $usuario): ?Usuario -> SELECT preparada por el nombre de usuario
    // TODO: public static buscarPorId(int $id): ?Usuario -> el de la sesión (se lee de la base de datos en cada petición)
    // TODO: private static desdeFila(array|false $fila): ?Usuario -> el objeto a partir de la fila (o null si no hay fila)
    // TODO: public claveCorrecta(string $clave): bool -> password_verify con el hash guardado
    // TODO: public puedeEditar(): bool -> solo el rol encargado cambia las unidades; consulta solo mira
