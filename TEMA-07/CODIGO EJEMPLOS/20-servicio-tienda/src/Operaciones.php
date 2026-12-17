<?php
/*
 * src/Operaciones.php — Las operaciones del servicio web de la tienda.
 *
 * Es la "fachada" del servicio: valida lo que llega (los parámetros son mixed: ver entero()), llama a las clases del modelo (Producto, Familia, Stock, que
 * usan PDO) y convierte los errores en SoapFault:
 *   - SoapFault('Client', ...) si la petición es incorrecta (un código que no existe, un número no válido);
 *   - SoapFault('Server', ...) si falla la base de datos: el detalle técnico va al registro (error_log), nunca al
 *     cliente.
 * Cualquier otra excepción que se escapara de un método rompería la respuesta (el cliente recibiría HTML).
 * Los comentarios @soap, @param y @return son los que lee php2wsdl para generar servidorSoap/servicio.wsdl.
 */
declare(strict_types=1);

namespace Clases;

use PDOException;
use SoapFault;

class Operaciones
{
    /**
     * Obtiene el PVP de un producto a partir de su código.
     *
     * @soap
     * @param int $codP
     * @return float
     */
    public function getPvp(mixed $codP): float
    {
        $codP = $this->entero($codP, 'producto');
        $producto = $this->conBaseDatos(fn() => Producto::buscar($codP));
        if ($producto === null) {
            throw new SoapFault('Client', "No existe el producto $codP.");
        }
        return $producto->pvp;
    }

    /**
     * Devuelve el número de unidades de un producto que hay en una tienda.
     *
     * @soap
     * @param int $codP
     * @param int $codT
     * @return int
     */
    public function getStock(mixed $codP, mixed $codT): int
    {
        $codP = $this->entero($codP, 'producto');
        $codT = $this->entero($codT, 'tienda');
        return $this->conBaseDatos(function () use ($codP, $codT): int {
            if (Producto::buscar($codP) === null) {
                throw new SoapFault('Client', "No existe el producto $codP.");
            }
            if (!Stock::existeTienda($codT)) {
                throw new SoapFault('Client', "No existe la tienda $codT.");
            }
            return Stock::unidades($codP, $codT);
        });
    }

    /**
     * Devuelve un array con los códigos de todas las familias.
     *
     * @soap
     * @return string[]
     */
    public function getFamilias(): array
    {
        return $this->conBaseDatos(fn() => Familia::codigos());
    }

    /**
     * Devuelve un array con los nombres de los productos de una familia.
     *
     * @soap
     * @param string $codF
     * @return string[]
     */
    public function getProductosFamilia(mixed $codF): array
    {
        $productos = $this->productosDeFamilia($codF);
        return array_map(fn(Producto $p): string => $p->nombre, $productos);
    }

    /**
     * Devuelve los productos de una familia con todos sus datos (id, nombre corto, nombre, PVP y familia).
     *
     * @soap
     * @param string $codF
     * @return \Clases\Producto[]
     */
    public function getProductos(mixed $codF): array
    {
        return $this->productosDeFamilia($codF);
    }

    /** @return Producto[] */
    private function productosDeFamilia(mixed $codF): array
    {
        $codF = is_string($codF) ? strtoupper(trim($codF)) : '';
        if (!preg_match('/^[A-Z0-9]{1,6}$/', $codF)) {
            throw new SoapFault('Client', 'El código de familia no es válido.');
        }
        return $this->conBaseDatos(function () use ($codF): array {
            if (!Familia::existe($codF)) {
                throw new SoapFault('Client', "No existe la familia $codF.");
            }
            return Producto::deFamilia($codF);
        });
    }

    /**
     * Valida un código numérico. Los parámetros son "mixed" y se comprueban aquí: con "int" en la firma, un texto
     * como "abc" provocaría un TypeError que llegaría al cliente como una SoapFault "Server" con un mensaje técnico.
     * (Los métodos privados no se publican en el servicio.)
     */
    private function entero(mixed $valor, string $que): int
    {
        $numero = is_scalar($valor) ? filter_var($valor, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) : false;
        if ($numero === false) {
            throw new SoapFault('Client', "El código de $que debe ser un número entero positivo.");
        }
        return $numero;
    }

    /**
     * Ejecuta una consulta y convierte un fallo de la base de datos en una SoapFault "Server".
     * (Los métodos privados no se publican en el servicio.)
     */
    private function conBaseDatos(callable $consulta): mixed
    {
        try {
            return $consulta();
        } catch (PDOException $ex) {
            error_log('Servicio de la tienda: ' . $ex->getMessage());
            throw new SoapFault('Server', 'El servicio no está disponible en este momento. Inténtalo más tarde.');
        }
    }
}
