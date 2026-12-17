<?php
/*
 * src/ClienteTienda.php — El cliente SOAP del servicio de la tienda (carpeta 20), con su WSDL.
 *
 * La página no habla SOAP directamente: usa estas funciones. Si el servicio falla, lanzan RuntimeException con un
 * mensaje para el usuario (el detalle técnico va al registro de errores). Si la petición es incorrecta (SoapFault
 * "Client"), el mensaje del servicio sí se puede enseñar: está pensado para eso.
 *
 * La dirección del WSDL: el servicio de la carpeta 20 arrancado con   php -S 127.0.0.1:8000 -t servidorSoap
 * (o la variable de entorno URL_WSDL_TIENDA).
 */
declare(strict_types=1);

final class ClienteTienda
{
    /** El servicio todavía no tiene una operación que dé la lista de tiendas: de momento, las conocemos nosotros. */
    public const TIENDAS = [1 => 'CENTRAL', 2 => 'SUCURSAL1', 3 => 'SUCURSAL2'];

    private static ?SoapClient $cliente = null;

    private static function cliente(): SoapClient
    {
        if (self::$cliente === null) {
            $urlWsdl = getenv('URL_WSDL_TIENDA') ?: 'http://127.0.0.1:8000/servicioW.php?wsdl';
            try {
                self::$cliente = new SoapClient($urlWsdl, ['cache_wsdl' => WSDL_CACHE_NONE, 'connection_timeout' => 5]);
            } catch (SoapFault $fault) {
                error_log('Servicio de la tienda (WSDL): ' . $fault->getMessage());
                throw new RuntimeException('El servicio de la tienda no está disponible. Inténtalo más tarde.');
            }
        }
        return self::$cliente;
    }

    /** Llama a una operación del servicio y traduce sus errores. */
    private static function llamar(string $operacion, array $parametros): mixed
    {
        try {
            return self::cliente()->__soapCall($operacion, $parametros);
        } catch (SoapFault $fault) {
            if (str_ends_with((string) $fault->faultcode, 'Client')) {
                throw new RuntimeException($fault->getMessage());          // error de la petición: se puede mostrar
            }
            error_log("Servicio de la tienda ($operacion): " . $fault->getMessage());
            throw new RuntimeException('El servicio de la tienda no está disponible. Inténtalo más tarde.');
        }
    }

    /** @return string[] */
    public static function familias(): array
    {
        return self::llamar('getFamilias', []);
    }

    /** @return object[] productos (id, nombre_corto, nombre, pvp, familia) de una familia */
    public static function productos(string $familia): array
    {
        return self::llamar('getProductos', [$familia]);
    }

    public static function stock(int $producto, int $tienda): int
    {
        return self::llamar('getStock', [$producto, $tienda]);
    }
}
