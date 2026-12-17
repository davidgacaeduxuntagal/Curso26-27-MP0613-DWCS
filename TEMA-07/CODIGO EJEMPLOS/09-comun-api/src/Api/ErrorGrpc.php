<?php
/*
 * Api\ErrorGrpc
 *  Error de un servicio gRPC: un código de Api\Grpc::ESTADOS (5 = NOT_FOUND, 3 = INVALID_ARGUMENT...)
 *  y un mensaje. Viaja en los trailers grpc-status y grpc-message.
 */
declare(strict_types=1);

namespace Api;

final class ErrorGrpc extends \RuntimeException
{
    public function __construct(public readonly int $codigo, string $mensaje)
    {
        parent::__construct($mensaje);
    }
}
