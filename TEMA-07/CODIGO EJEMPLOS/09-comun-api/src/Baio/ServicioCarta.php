<?php
/*
 * Baio\ServicioCarta
 *  La implementación del servicio gRPC "Carta" de proto/carta.proto: un método por cada "rpc". Recibe y
 *  devuelve los mensajes generados por protoc (Baio\Grpc\...), no arrays. Los errores se lanzan como
 *  ErrorGrpc con el código de gRPC adecuado.
 */
declare(strict_types=1);

namespace Baio;

use Api\ErrorGrpc;
use Baio\Grpc\FiltroPlatos;
use Baio\Grpc\ListaPlatos;
use Baio\Grpc\PedirPlato;
use Baio\Grpc\Plato;

final class ServicioCarta
{
    public function __construct(private readonly RepositorioPlatos $repositorio)
    {
    }

    /** rpc ObtenerPlato (PedirPlato) returns (Plato) */
    public function ObtenerPlato(PedirPlato $peticion): Plato
    {
        if ($peticion->getId() <= 0) {
            throw new ErrorGrpc(3, 'El id debe ser positivo');            // INVALID_ARGUMENT
        }
        $plato = $this->repositorio->buscar($peticion->getId());
        if ($plato === null) {
            throw new ErrorGrpc(5, "No existe el plato {$peticion->getId()}");   // NOT_FOUND
        }
        return self::aMensaje($plato);
    }

    /** rpc ListarPlatos (FiltroPlatos) returns (ListaPlatos) */
    public function ListarPlatos(FiltroPlatos $filtro): ListaPlatos
    {
        $lista = new ListaPlatos();
        $lista->setPlatos(array_map([self::class, 'aMensaje'], $this->buscar($filtro)));
        return $lista;
    }

    /** rpc SeguirPlatos (FiltroPlatos) returns (stream Plato): un generador = un mensaje cada vez */
    public function SeguirPlatos(FiltroPlatos $filtro): \Generator
    {
        foreach ($this->buscar($filtro) as $plato) {
            yield self::aMensaje($plato);
        }
    }

    /** Array del repositorio -> mensaje Plato. */
    public static function aMensaje(array $plato): Plato
    {
        return new Plato([
            'id' => $plato['id'],
            'nombre' => $plato['nombre'],
            'categoria' => $plato['categoria'],
            'precio' => $plato['precio'],
            'vegetariano' => $plato['vegetariano'],
            'alergenos' => $plato['alergenos'],
        ]);
    }

    private function buscar(FiltroPlatos $filtro): array
    {
        // En proto3 un campo sin enviar vale su "cero": "" o false o 0. Por eso 0 = "sin límite".
        $filtros = [];
        if ($filtro->getCategoria() !== '') {
            $filtros['categoria'] = $filtro->getCategoria();
        }
        if ($filtro->getSoloVegetarianos()) {
            $filtros['vegetariano'] = true;
        }
        if ($filtro->getPrecioMax() > 0) {
            $filtros['precioMax'] = $filtro->getPrecioMax();
        }
        return $this->repositorio->listar($filtros);
    }
}
