<?php
/*
 * src/Cliente/ErrorCliente.php — Un error al hablar con el servicio, ya traducido a un mensaje para la familia.
 * $volverAEntrar es true si el problema es de autenticación (token caducado, contraseña incorrecta).
 */
declare(strict_types=1);

namespace Secretaria\Cliente;

use Exception;

// final class ErrorCliente extends Exception: mensaje para el usuario y si hay que volver a entrar
final class ErrorCliente extends Exception
{
    public const SIN_SERVICIO = 'El servicio de la secretaría no responde. Inténtalo más tarde.';

    public function __construct(string $mensaje, public readonly bool $volverAEntrar = false)
    {
        parent::__construct($mensaje);
    }
}
