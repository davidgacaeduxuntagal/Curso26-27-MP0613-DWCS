<?php
/*
 * TAREA-07 BÁSICA: La carta del Bar Baio por SOAP
 *  - CartaBaio.php: la clase que implementa el servicio (servicio.php la publica con SoapServer::setClass).
 *    Cada método público es una operación del WSDL y lo que devuelve tiene la forma del tipo de su <part>:
 *      ListaCategorias -> ['categoria' => ['Raciones', 'Platos', ...]]
 *      ListaPlatos     -> ['plato' => [Plato, Plato, ...]]
 *  - No sabe nada de HTTP ni de XML (solo lanza SoapFault): se podría probar sin servidor.
 */
declare(strict_types=1);

// clase CartaBaio: el servicio web; recibe en el constructor la ruta de carta.json
class CartaBaio
{
    public function __construct(private string $rutaCarta)
    {
    }

    // private function leerCarta(): array -> las categorías de carta.json (cada una con su nombre y sus platos)
    private function leerCarta(): array
    {
        // si no se puede leer la carta, Fault "Server" (la culpa no es del cliente) sin detalles internos
        $json = is_readable($this->rutaCarta) ? file_get_contents($this->rutaCarta) : false;
        try {
            $datos = json_decode((string) $json, true, 512, JSON_THROW_ON_ERROR);
        } catch (JsonException) {
            throw new SoapFault('Server', 'La carta no está disponible en este momento.');
        }
        return $datos['categorias'] ?? [];
    }

    // public function getCategorias(): array -> operación getCategorias: ['categoria' => lista de nombres]
    public function getCategorias(): array
    {
        $nombres = [];
        foreach ($this->leerCarta() as $categoria) {
            $nombres[] = $categoria['nombre'];
        }
        return ['categoria' => $nombres];
    }

    // public function getPlatos(string $categoria): array -> operación getPlatos: ['plato' => lista de objetos Plato]
    public function getPlatos(string $categoria): array
    {
        foreach ($this->leerCarta() as $datosCategoria) {
            if ($datosCategoria['nombre'] === $categoria) {
                $platos = [];
                foreach ($datosCategoria['platos'] as $datosPlato) {
                    $platos[] = Plato::desdeArray($datosPlato);
                }
                return ['plato' => $platos];
            }
        }
        // la categoría no existe: Fault "Client" (la culpa es de la petición) con un mensaje para el usuario
        throw new SoapFault('Client', "No existe la categoría «{$categoria}» en la carta.");
    }

    // public function getPrecio(string $codigo): float -> operación getPrecio: precio del plato o Fault si no existe o está agotado
    public function getPrecio(string $codigo): float
    {
        foreach ($this->leerCarta() as $datosCategoria) {
            foreach ($datosCategoria['platos'] as $datosPlato) {
                if ($datosPlato['codigo'] === $codigo) {
                    if (!$datosPlato['disponible']) {
                        throw new SoapFault('Client', "{$datosPlato['nombre']} ({$codigo}) no está disponible hoy.");
                    }
                    return (float) $datosPlato['precio'];
                }
            }
        }
        throw new SoapFault('Client', "No hay ningún plato con el código {$codigo}.");
    }
}
