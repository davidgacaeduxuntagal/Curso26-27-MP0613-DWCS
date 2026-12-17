<?php
/*
 * Prestamos\Controlador\PortatilesControlador: las rutas de /api/v1/portatiles (solo lectura).
 */
declare(strict_types=1);

namespace Prestamos\Controlador;

use Prestamos\Datos\PortatilRepositorio;
use Prestamos\Http\ErrorHttp;
use Prestamos\Http\Peticion;
use Prestamos\Http\Respuesta;
use Prestamos\Paginacion;
use Prestamos\Validador;

// final class PortatilesControlador: recibe el repositorio de portátiles
final class PortatilesControlador
{
    // const ORDENES: lista blanca de valores de ?orden= y su ORDER BY ("-" delante = descendente)
    private const ORDENES = [
        'codigo' => 'codigo',
        '-codigo' => 'codigo DESC',
        'modelo' => 'modelo, codigo',
        '-modelo' => 'modelo DESC, codigo',
        'carro' => 'carro, codigo',
        '-carro' => 'carro DESC, codigo',
    ];

    public function __construct(private readonly PortatilRepositorio $portatiles)
    {
    }

    // public function listar(Peticion $peticion): Respuesta -> GET /api/v1/portatiles
    public function listar(Peticion $peticion): Respuesta
    {
        // validar los filtros (estado, carro), el orden y la página: 400 con un error por cada parámetro que falla
        $validador = new Validador();
        $filtros = [];
        if (isset($peticion->consulta['estado'])) {
            $filtros['estado'] = $validador->opcion($peticion->consulta['estado'], 'estado', PortatilRepositorio::ESTADOS,
                'El estado es uno de estos: ' . implode(', ', PortatilRepositorio::ESTADOS));
        }
        if (isset($peticion->consulta['carro'])) {
            $filtros['carro'] = $validador->texto($peticion->consulta['carro'], 'carro', 1, 1,
                'El carro es una letra mayúscula (A, B, C...)', '/^[A-Z]$/');
        }
        if (isset($peticion->consulta['orden'])) {
            $filtros['orden'] = $validador->opcion($peticion->consulta['orden'], 'orden', array_keys(self::ORDENES),
                'El orden es uno de estos: ' . implode(', ', array_keys(self::ORDENES)));
        }
        $paginacion = Paginacion::desdeConsulta($peticion->consulta, $validador);
        $validador->comprobar(400, 'Parámetros no válidos');

        // buscar la página pedida, contar el total y responder con X-Total-Count y Link
        $orden = self::ORDENES[$filtros['orden'] ?? 'codigo'];
        $total = $this->portatiles->contar($filtros);
        $datos = $this->portatiles->buscar($filtros, $orden, $paginacion->porPagina, $paginacion->desde());
        return $paginacion->respuesta('/api/v1/portatiles', $filtros, $datos, $total);
    }

    // public function ver(Peticion $peticion): Respuesta -> GET /api/v1/portatiles/{id}: el portátil o 404
    public function ver(Peticion $peticion): Respuesta
    {
        $id = (int) $peticion->parametros['id'];
        $portatil = $this->portatiles->buscarPorId($id);
        if ($portatil === null) {
            throw new ErrorHttp(404, 'No encontrado', "No existe el portátil $id.");
        }
        return Respuesta::recurso($peticion, $portatil);
    }
}
