<?php
/*
 * Prestamos\Controlador\PrestamosControlador: las rutas de /api/v1/prestamos.
 * Permisos: el profesorado (rol docente) ve, cambia y anula SOLO sus préstamos; la coordinación TIC (rol tic),
 * todos. El usuario siempre es el del token: lo que diga el cuerpo (usuario_id...) no se tiene en cuenta.
 * Orden de las comprobaciones: 401 (token) → 415 / 400 (cuerpo) → 404 → 403 → 428 / 412 (If-Match) → 422 → 409.
 */
declare(strict_types=1);

namespace Prestamos\Controlador;

use DateTimeImmutable;
use Prestamos\Datos\PortatilRepositorio;
use Prestamos\Datos\PrestamoRepositorio;
use Prestamos\Http\ErrorHttp;
use Prestamos\Http\Peticion;
use Prestamos\Http\Respuesta;
use Prestamos\Paginacion;
use Prestamos\Validador;

// final class PrestamosControlador: recibe los repositorios y la fecha de hoy
final class PrestamosControlador
{
    public function __construct(
        private readonly PrestamoRepositorio $prestamos,
        private readonly PortatilRepositorio $portatiles,
        private readonly string $hoy,
    ) {
    }

    // public function listar(Peticion $peticion): Respuesta -> GET /api/v1/prestamos[?fecha=&page=&per_page=]: los míos (docente) o todos (tic), paginados
    public function listar(Peticion $peticion): Respuesta
    {
        $validador = new Validador();
        $filtros = [];
        if (isset($peticion->consulta['fecha'])) {
            $filtros['fecha'] = $validador->fecha($peticion->consulta['fecha'], 'fecha', 'La fecha tiene el formato aaaa-mm-dd');
        }
        $paginacion = Paginacion::desdeConsulta($peticion->consulta, $validador);
        $validador->comprobar(400, 'Parámetros no válidos');

        $usuarioId = $peticion->usuario['rol'] === 'tic' ? null : $peticion->usuario['id'];
        $total = $this->prestamos->contar($usuarioId, $filtros['fecha'] ?? null);
        $datos = $this->prestamos->listar($usuarioId, $filtros['fecha'] ?? null, $paginacion->porPagina, $paginacion->desde());
        return $paginacion->respuesta('/api/v1/prestamos', $filtros, $datos, $total);
    }

    // public function ver(Peticion $peticion): Respuesta -> GET /api/v1/prestamos/{id}: 404, 403 o el préstamo
    public function ver(Peticion $peticion): Respuesta
    {
        return Respuesta::recurso($peticion, $this->buscarPermitido($peticion));
    }

    // public function crear(Peticion $peticion): Respuesta -> POST /api/v1/prestamos: valida (422), guarda (409 si el portátil está ocupado) y responde 201 + Location
    public function crear(Peticion $peticion): Respuesta
    {
        $datos = $this->validar($peticion->json());
        $id = $this->prestamos->crear($datos, $peticion->usuario['id']);
        if ($id === null) {
            throw $this->ocupado($datos);
        }
        return Respuesta::recurso($peticion, $this->prestamos->buscar($id), 201, ['Location' => "/api/v1/prestamos/$id"]);
    }

    // public function modificar(Peticion $peticion): Respuesta -> PATCH /api/v1/prestamos/{id}: If-Match obligatorio; los cambios se mezclan con los datos actuales y se validan como al crear
    public function modificar(Peticion $peticion): Respuesta
    {
        $cambios = $peticion->json();
        return $this->prestamos->enExclusiva(function () use ($peticion, $cambios): Respuesta {
            $actual = $this->buscarPermitido($peticion);                         // 404 o 403
            $this->comprobarVersion($peticion, $actual);                        // 428 o 412
            $campos = ['portatil_id', 'fecha', 'franja', 'grupo', 'observaciones'];
            $datos = $this->validar(array_merge(array_intersect_key($actual, array_flip($campos)), $cambios));   // 422
            if (!$this->prestamos->actualizar($actual['id'], $datos)) {
                throw $this->ocupado($datos);                                    // 409
            }
            return Respuesta::recurso($peticion, $this->prestamos->buscar($actual['id']));
        });
    }

    // public function anular(Peticion $peticion): Respuesta -> DELETE /api/v1/prestamos/{id}: 404, 403, 428, 412 o 204 sin cuerpo
    public function anular(Peticion $peticion): Respuesta
    {
        return $this->prestamos->enExclusiva(function () use ($peticion): Respuesta {
            $actual = $this->buscarPermitido($peticion);
            $this->comprobarVersion($peticion, $actual);
            $this->prestamos->borrar($actual['id']);
            return Respuesta::vacia(204);
        });
    }

    // private function buscarPermitido(Peticion $peticion): array -> el préstamo de la ruta; 404 si no existe, 403 si es de otro profesor (salvo para la coordinación TIC)
    private function buscarPermitido(Peticion $peticion): array
    {
        $id = (int) $peticion->parametros['id'];
        $prestamo = $this->prestamos->buscar($id);
        if ($prestamo === null) {
            throw new ErrorHttp(404, 'No encontrado', "No existe el préstamo $id.");
        }
        if ($peticion->usuario['rol'] !== 'tic' && $prestamo['usuario_id'] !== $peticion->usuario['id']) {
            throw new ErrorHttp(403, 'Prohibido', 'Ese préstamo es de otro profesor: solo puedes ver y cambiar los tuyos.');
        }
        return $prestamo;
    }

    // private function comprobarVersion(Peticion $peticion, array $actual): void -> 428 si falta If-Match; 412 (con el ETag actual) si alguien lo ha cambiado desde que el cliente lo leyó
    private function comprobarVersion(Peticion $peticion, array $actual): void
    {
        $etag = Respuesta::etag($actual);
        if ($peticion->cabecera('If-Match') === null) {
            throw new ErrorHttp(428, 'Falta la precondición',
                'Envía la cabecera If-Match con el ETag del préstamo (GET /api/v1/prestamos/' . $actual['id'] . ').');
        }
        if (!$peticion->etagCoincide('If-Match', $etag)) {
            throw new ErrorHttp(412, 'La precondición ha fallado',
                'El préstamo ha cambiado desde que lo leíste: vuelve a pedirlo y revisa los datos.', [], ['ETag' => $etag]);
        }
    }

    // private function validar(array $datos): array -> los 5 campos limpios o 422 con un error por campo: portátil que existe y está disponible, fecha de hoy a hoy + 30 de lunes a viernes, franja 1-6, grupo y observaciones
    private function validar(array $datos): array
    {
        $validador = new Validador();
        $portatilId = $validador->entero($datos['portatil_id'] ?? null, 'portatil_id', 1, PHP_INT_MAX,
            'Indica el id del portátil (un número entero)');
        $fecha = $validador->fecha($datos['fecha'] ?? null, 'fecha', 'Indica la fecha con el formato aaaa-mm-dd');
        $franja = $validador->entero($datos['franja'] ?? null, 'franja', 1, 6, 'La franja es una sesión de 1 a 6');
        $grupo = $validador->texto($datos['grupo'] ?? null, 'grupo', 2, 30,
            'El grupo tiene de 2 a 30 caracteres: letras, números, espacios y º ª . - /', '/^[\p{L}\p{N} ºª.\/-]+$/u');
        $observaciones = $validador->texto($datos['observaciones'] ?? '', 'observaciones', 0, 200,
            'Las observaciones son un texto de 200 caracteres como mucho');

        // reglas del instituto (solo si el formato era correcto)
        if ($portatilId !== null) {
            $portatil = $this->portatiles->buscarPorId($portatilId);
            if ($portatil === null) {
                $validador->error('portatil_id', 'No existe ningún portátil con ese id');
            } elseif ($portatil['estado'] !== 'disponible') {
                $validador->error('portatil_id', "El portátil {$portatil['codigo']} está {$portatil['estado']}: no se puede prestar");
            }
        }
        if ($fecha !== null) {
            $limite = (new DateTimeImmutable($this->hoy))->modify('+' . DIAS_ANTELACION . ' days')->format('Y-m-d');
            if ($fecha < $this->hoy) {                         // aaaa-mm-dd se puede comparar como texto
                $validador->error('fecha', 'La fecha no puede ser anterior a hoy');
            } elseif ($fecha > $limite) {
                $validador->error('fecha', 'Solo se puede reservar con ' . DIAS_ANTELACION . ' días de antelación como mucho');
            } elseif ((int) (new DateTimeImmutable($fecha))->format('N') > 5) {     // N: 1 = lunes ... 7 = domingo
                $validador->error('fecha', 'Los portátiles se prestan de lunes a viernes');
            }
        }
        $validador->comprobar(422, 'Datos no válidos');

        return ['portatil_id' => $portatilId, 'fecha' => $fecha, 'franja' => $franja, 'grupo' => $grupo,
                'observaciones' => $observaciones];
    }

    // private function ocupado(array $datos): ErrorHttp -> 409: el portátil ya está prestado en esa fecha y franja
    private function ocupado(array $datos): ErrorHttp
    {
        $portatil = $this->portatiles->buscarPorId($datos['portatil_id']);
        return new ErrorHttp(409, 'Conflicto',
            "El portátil {$portatil['codigo']} ya está prestado el {$datos['fecha']} en la sesión {$datos['franja']}.");
    }
}
