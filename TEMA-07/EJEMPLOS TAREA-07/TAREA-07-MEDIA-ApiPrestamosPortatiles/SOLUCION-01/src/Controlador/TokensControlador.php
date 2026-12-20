<?php
/*
 * Prestamos\Controlador\TokensControlador: iniciar sesión (POST /api/v1/tokens) y cerrarla
 * (DELETE /api/v1/tokens/actual).
 */
declare(strict_types=1);

namespace Prestamos\Controlador;

use Prestamos\Autenticacion;
use Prestamos\Http\Peticion;
use Prestamos\Http\Respuesta;
use Prestamos\Validador;

// final class TokensControlador: recibe la clase Autenticacion
final class TokensControlador
{
    public function __construct(private readonly Autenticacion $autenticacion)
    {
    }

    // public function crear(Peticion $peticion): Respuesta -> POST /api/v1/tokens {"usuario", "clave"}: 422 si faltan, 401 si no coinciden, 201 con el token (Cache-Control: no-store)
    public function crear(Peticion $peticion): Respuesta
    {
        $datos = $peticion->json();                                  // 415 o 400
        $validador = new Validador();
        $usuario = $validador->texto($datos['usuario'] ?? null, 'usuario', 1, 50, 'Escribe el nombre de usuario');
        $clave = $datos['clave'] ?? null;                            // la contraseña no se recorta
        if (!is_string($clave) || $clave === '' || strlen($clave) > 200) {
            $validador->error('clave', 'Escribe la contraseña');
        }
        $validador->comprobar(422, 'Datos no válidos');

        $sesion = $this->autenticacion->iniciarSesion((string) $usuario, (string) $clave);   // 401
        // no-store: ninguna caché (ni del navegador ni intermedia) debe guardar un token
        return Respuesta::json($sesion, 201, ['Location' => '/api/v1/tokens/actual', 'Cache-Control' => 'no-store']);
    }

    // public function borrar(Peticion $peticion): Respuesta -> DELETE /api/v1/tokens/actual: el token de la petición deja de valer (204)
    public function borrar(Peticion $peticion): Respuesta
    {
        $this->autenticacion->cerrarSesion($peticion);
        return Respuesta::vacia(204);
    }
}
