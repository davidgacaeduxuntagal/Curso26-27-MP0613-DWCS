<?php
/*
 * Prestamos\Autenticacion: tokens Bearer.
 *   - iniciarSesion(): usuario + contraseña (password_verify) → token aleatorio con caducidad;
 *   - usuarioDe(): lee "Authorization: Bearer <token>" y devuelve su usuario, o un 401 con WWW-Authenticate;
 *   - cerrarSesion(): borra el token.
 * El token viaja en cada petición (sin cookies ni sesión de PHP): la API no guarda estado entre peticiones.
 */
declare(strict_types=1);

namespace Prestamos;

use Prestamos\Datos\UsuarioRepositorio;
use Prestamos\Http\ErrorHttp;
use Prestamos\Http\Peticion;

// final class Autenticacion: el repositorio de usuarios y la duración de los tokens en segundos
final class Autenticacion
{
    public function __construct(
        private readonly UsuarioRepositorio $usuarios,
        private readonly int $segundos,
    ) {
    }

    // public function iniciarSesion(string $usuario, string $clave): array -> password_verify; token de random_bytes que se guarda como hash SHA-256 con su caducidad; 401 si no coinciden
    public function iniciarSesion(string $usuario, string $clave): array
    {
        $fila = $this->usuarios->buscarPorNombre($usuario);
        // el mismo mensaje si el usuario no existe o la contraseña no coincide: no se dan pistas
        if ($fila === null || !password_verify($clave, $fila['hash'])) {
            throw self::noAutenticado('Usuario o contraseña incorrectos.', false);
        }
        $token = bin2hex(random_bytes(32));             // 64 caracteres hexadecimales imposibles de adivinar
        $caduca = time() + $this->segundos;
        $this->usuarios->guardarToken(hash('sha256', $token), $fila['id'], $caduca);
        return [
            'token' => $token,
            'tipo' => 'Bearer',
            'caduca' => date(DATE_ATOM, $caduca),
            'usuario' => ['id' => $fila['id'], 'nombre' => $fila['nombre'], 'rol' => $fila['rol']],
        ];
    }

    // public function usuarioDe(Peticion $peticion): array -> el usuario (id, usuario, nombre, rol) del token; 401 si falta, no es válido o ha caducado
    public function usuarioDe(Peticion $peticion): array
    {
        $usuario = $this->usuarios->buscarPorToken(hash('sha256', self::tokenDe($peticion)));
        if ($usuario === null) {
            throw self::noAutenticado('El token no es válido o ya se ha cerrado esa sesión.');
        }
        if ($usuario['caduca'] < time()) {
            throw self::noAutenticado('El token ha caducado: vuelve a iniciar sesión (POST /api/v1/tokens).');
        }
        unset($usuario['caduca']);
        return $usuario;
    }

    // public function cerrarSesion(Peticion $peticion): void -> borra el token de la petición
    public function cerrarSesion(Peticion $peticion): void
    {
        $this->usuarios->borrarToken(hash('sha256', self::tokenDe($peticion)));
    }

    // private static function tokenDe(Peticion $peticion): string -> el token de la cabecera "Authorization: Bearer <64 hexadecimales>"; 401 si falta o tiene otra forma
    private static function tokenDe(Peticion $peticion): string
    {
        $cabecera = $peticion->cabecera('Authorization');
        if ($cabecera === null || $cabecera === '') {
            throw self::noAutenticado('Falta la cabecera Authorization: Bearer <token>. Consigue un token con POST /api/v1/tokens.', false);
        }
        if (preg_match('/^Bearer ([0-9a-f]{64})$/', $cabecera, $partes) !== 1) {
            throw self::noAutenticado('La cabecera Authorization debe ser "Bearer " seguido del token.');
        }
        return $partes[1];
    }

    // private static function noAutenticado(string $detalle, bool $tokenErroneo = true): ErrorHttp -> 401 con la cabecera WWW-Authenticate, obligatoria en un 401
    private static function noAutenticado(string $detalle, bool $tokenErroneo = true): ErrorHttp
    {
        $desafio = 'Bearer realm="prestamos"' . ($tokenErroneo ? ', error="invalid_token"' : '');
        return new ErrorHttp(401, 'No autenticado', $detalle, [], ['WWW-Authenticate' => $desafio]);
    }
}
