<?php
/*
 * Prestamos\Autenticacion: tokens Bearer.
 *   - iniciarSesion(): usuario + contraseña (password_verify) → token aleatorio con caducidad;
 *   - usuarioDe(): lee "Authorization: Bearer <token>" y devuelve su usuario, o un 401 con WWW-Authenticate;
 *   - cerrarSesion(): borra el token.
 * El token viaja en cada petición (sin cookies ni sesión de PHP): la API no guarda estado entre peticiones.
 */

// TODO: final class Autenticacion: el repositorio de usuarios y la duración de los tokens en segundos
    // TODO: public function iniciarSesion(string $usuario, string $clave): array -> password_verify; token de random_bytes que se guarda como hash SHA-256 con su caducidad; 401 si no coinciden
    // TODO: public function usuarioDe(Peticion $peticion): array -> el usuario (id, usuario, nombre, rol) del token; 401 si falta, no es válido o ha caducado
    // TODO: public function cerrarSesion(Peticion $peticion): void -> borra el token de la petición
    // TODO: private static function tokenDe(Peticion $peticion): string -> el token de la cabecera "Authorization: Bearer <64 hexadecimales>"; 401 si falta o tiene otra forma
    // TODO: private static function noAutenticado(string $detalle, bool $tokenErroneo = true): ErrorHttp -> 401 con la cabecera WWW-Authenticate, obligatoria en un 401
