<?php
/*
 * src/Modelo/Usuario.php: un usuario de la aplicación (profesorado o coordinación TIC) y sus consultas.
 */
// TODO: final class Usuario extends Conexion: id, usuario, nombre y rol (readonly) y el hash de la contraseña
    // TODO: private static desdeFila(array $fila): self -> el objeto a partir de una fila de la tabla usuarios
    // TODO: public static buscarPorNombre(string $usuario): ?self -> para el login (consulta preparada)
    // TODO: public static buscarPorId(int $id): ?self -> el usuario de la sesión
    // TODO: public claveCorrecta(string $clave): bool -> password_verify con el hash guardado
    // TODO: public esCoordinacion(): bool
    // TODO: public nombreRol(): string -> "coordinación TIC" o "profesorado"
    // TODO: public puedeBorrar(array $incidencia): bool -> la coordinación, siempre; el profesorado, solo las suyas y abiertas
