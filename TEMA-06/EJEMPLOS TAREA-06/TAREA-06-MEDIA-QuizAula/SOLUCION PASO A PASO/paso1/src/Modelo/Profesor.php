<?php
/*
 * QuizAula\Modelo\Profesor: un profesor de la tabla profesores. El hash de su contraseña es privado: desde fuera
 * solo se puede preguntar si una contraseña es correcta.
 */

// TODO: final class Profesor extends Conexion
    // TODO: constructor con promoción de propiedades readonly: id, usuario, nombre y hash (privado)
    // TODO: public static function buscarPorUsuario(string $usuario): ?self -> consulta preparada; null si no existe
    // TODO: public static function buscar(int $id): ?self -> el profesor de la sesión
    // TODO: public function claveCorrecta(string $clave): bool -> password_verify() con su hash
