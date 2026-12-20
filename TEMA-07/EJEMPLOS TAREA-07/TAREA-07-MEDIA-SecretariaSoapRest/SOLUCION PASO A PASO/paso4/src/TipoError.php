<?php
/*
 * src/TipoError.php — Los errores que puede dar el servicio y cómo se cuentan en cada "idioma":
 * con un código de estado en REST y con un faultcode en SOAP.
 */
declare(strict_types=1);

namespace Secretaria;

// enum TipoError: Autenticacion, Permiso, NoEncontrado y Validacion
enum TipoError
{
    case Autenticacion;      // falta el token, no vale o ha caducado; o la contraseña no es correcta
    case Permiso;            // el token vale, pero ese alumno no es de la familia
    case NoEncontrado;       // la evaluación no existe
    case Validacion;         // un dato con un formato incorrecto (un NIA que no tiene 8 cifras)

    // public function estadoHttp(): int -> 401, 403, 404 o 422
    public function estadoHttp(): int
    {
        return match ($this) {
            self::Autenticacion => 401,
            self::Permiso => 403,
            self::NoEncontrado => 404,
            self::Validacion => 422,
        };
    }

    // public function titulo(): string -> el "title" del problem+json
    public function titulo(): string
    {
        return match ($this) {
            self::Autenticacion => 'No autenticado',
            self::Permiso => 'Acceso denegado',
            self::NoEncontrado => 'No encontrado',
            self::Validacion => 'Datos no válidos',
        };
    }

    // public function codigoSoap(): string -> Client.Autenticacion, Client.Permiso o Client.Datos
    public function codigoSoap(): string
    {
        return match ($this) {
            self::Autenticacion => 'Client.Autenticacion',
            self::Permiso => 'Client.Permiso',
            self::NoEncontrado, self::Validacion => 'Client.Datos',
        };
    }
}
