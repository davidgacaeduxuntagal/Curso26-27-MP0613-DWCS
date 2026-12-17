<?php
/*
 * Prestamos\Datos\UsuarioRepositorio: el SQL de las tablas usuarios y tokens. De cada token solo se guarda su
 * hash SHA-256: si alguien roba una copia de la base de datos, no puede usar los tokens.
 */

// TODO: final class UsuarioRepositorio: recibe la conexión PDO en el constructor
    // TODO: public function buscarPorNombre(string $usuario): ?array -> id, usuario, nombre, hash y rol, o null
    // TODO: public function guardarToken(string $hash, int $usuarioId, int $caduca): void -> INSERT del token nuevo (y, de paso, DELETE de los caducados)
    // TODO: public function buscarPorToken(string $hash): ?array -> el usuario del token (id, usuario, nombre, rol) y su caducidad, o null
    // TODO: public function borrarToken(string $hash): void -> DELETE del token (cerrar sesión)
