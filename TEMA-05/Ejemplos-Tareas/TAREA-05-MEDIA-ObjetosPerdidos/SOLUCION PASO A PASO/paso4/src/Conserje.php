<?php
/*
 * Perdidos\Conserje: un conserje identificado (usuario y nombre) y el método que comprueba su contraseña
 * con password_verify() contra el hash guardado en la tabla conserjes (creado con password_hash()).
 */
// TODO: tipos estrictos, namespace Perdidos y las clases que se usan

// TODO: final class Conserje: usuario y nombre (readonly)
    // TODO: __construct(public readonly string $usuario, public readonly string $nombre)
    // TODO: public static function login(PDO $pdo, string $usuario, string $clave): ?self -> el conserje si la contraseña es correcta; si no, null
