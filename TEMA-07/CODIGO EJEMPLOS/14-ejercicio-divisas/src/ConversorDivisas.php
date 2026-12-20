<?php
/*
 * src/ConversorDivisas.php — La capa que habla con el servicio SOAP de tipos de cambio (Banco Central de Armenia),
 * usando las clases generadas en src/Divisas. La página (public/formulario.php) no sabe nada de SOAP: solo llama a
 * estos métodos. Si el servicio falla, lanzan RuntimeException con un mensaje que se puede enseñar al usuario
 * (el detalle técnico va al registro de errores).
 */
declare(strict_types=1);

namespace Clases;

use Clases\Divisas\ClassMap;
use Clases\Divisas\ServiceType\Service;
use Clases\Divisas\StructType\ExchangeRatesByDateByISO;
use Clases\Divisas\StructType\ISOCodes;
use Clases\Divisas\StructType\ISOCodesDetailed;
use RuntimeException;
use SoapFault;
use WsdlToPhp\PackageBase\AbstractSoapClientBase;

class ConversorDivisas
{
    public const URL_WSDL = 'https://api.cba.am/exchangerates.asmx?WSDL';
    private const ERROR = 'El servicio de tipos de cambio no está disponible. Inténtalo más tarde.';
    private const NS_DIFFGRAM = 'urn:schemas-microsoft-com:xml-diffgram-v1';

    private Service $servicio;

    public function __construct()
    {
        try {
            $this->servicio = new Service([
                AbstractSoapClientBase::WSDL_URL => self::URL_WSDL,
                AbstractSoapClientBase::WSDL_CLASSMAP => ClassMap::get(),
                // El WSDL de un servicio ajeno casi nunca cambia: con la caché en disco no se descarga en cada
                // petición (el servicio a veces tarda varios segundos). WSDL_CACHE_NONE es para cuando desarrollas
                // un servicio PROPIO y su WSDL cambia a menudo.
                AbstractSoapClientBase::WSDL_CACHE_WSDL => WSDL_CACHE_DISK,
                AbstractSoapClientBase::WSDL_CONNECTION_TIMEOUT => 15,
            ]);
        } catch (SoapFault $fault) {
            error_log('Error SOAP (WSDL): ' . $fault->getMessage());
            throw new RuntimeException(self::ERROR);
        }
    }

    /**
     * Códigos ISO de las divisas que publica el banco: ['AED' => 'AED', 'ARS' => 'ARS'...].
     * El WSDL tiene DOS tipos llamados ISOCodes (la petición de la operación, sin campos, y una fila del DataSet)
     * y el generador los ha juntado en una clase cuyo constructor pide el ISO. Le damos uno vacío: SoapClient
     * solo envía lo que el WSDL describe para la petición (nada). Revisar lo que se genera forma parte del trabajo.
     */
    public function codigos(): array
    {
        $respuesta = $this->servicio->ISOCodes(new ISOCodes(''));
        if ($respuesta === false) {
            $this->fallo();
        }
        $codigos = $respuesta->getISOCodesResult()?->getString() ?? [];
        return array_combine($codigos, $codigos);
    }

    /**
     * Divisas con su nombre en inglés: ['AED' => 'UAE dirham'...]. ISOCodesDetailed devuelve un DataSet de .NET:
     * un texto XML (el campo any) con dos elementos raíz (el esquema y los datos), que leemos con SimpleXML.
     */
    public function divisasConNombre(): array
    {
        $respuesta = $this->servicio->ISOCodesDetailed(new ISOCodesDetailed());
        if ($respuesta === false) {
            $this->fallo();
        }
        $xml = simplexml_load_string('<raiz>' . $respuesta->getISOCodesDetailedResult()->getAny() . '</raiz>');
        if ($xml === false) {
            error_log('ISOCodesDetailed: la respuesta no es un XML válido');
            throw new RuntimeException(self::ERROR);
        }
        $divisas = [];
        foreach ($xml->children(self::NS_DIFFGRAM)->diffgram->children()->DocumentElement->ISOCodes ?? [] as $fila) {
            $divisas[(string) $fila->ISO] = (string) $fila->DescriptionEN;
        }
        asort($divisas);
        return $divisas;
    }

    /**
     * Convierte euros a otra divisa con los cambios de una fecha. Usa el dram armenio (AMD) como intermediario:
     * euros × (AMD por euro) ÷ (AMD por unidad de la divisa). Cada cambio viene para "Amount" unidades (el rial
     * iraní, por cada 100): hay que dividir. Si ese día no hubo cambios (fin de semana, festivo, una fecha futura)
     * el servicio da los del día anterior con datos: devolvemos también la fecha que ha usado.
     *
     * @return array{importe: float, fecha: string}
     */
    public function convertir(float $euros, string $divisa, \DateTimeInterface $fecha): array
    {
        [$amdPorEuro, $dia] = $this->amdPorUnidad('EUR', $fecha);
        [$amdPorDivisa] = $divisa === 'EUR' ? [$amdPorEuro] : $this->amdPorUnidad($divisa, $fecha);
        return ['importe' => $euros * $amdPorEuro / $amdPorDivisa, 'fecha' => $dia];
    }

    /** @return array{0: float, 1: string} drams por una unidad de la divisa y fecha (AAAA-MM-DD) de ese cambio */
    private function amdPorUnidad(string $divisa, \DateTimeInterface $fecha): array
    {
        $peticion = new ExchangeRatesByDateByISO($fecha->format('Y-m-d\T00:00:00'), $divisa);
        $respuesta = $this->servicio->ExchangeRatesByDateByISO($peticion);
        if ($respuesta === false) {
            $this->fallo();
        }
        $resultado = $respuesta->getExchangeRatesByDateByISOResult();
        foreach ($resultado->getRates() ?? [] as $cambio) {
            $rate = (float) $cambio->getRate();
            if ($cambio->getISO() === $divisa && $rate > 0) {
                return [$rate / max(1, (int) $cambio->getAmount()), substr($resultado->getCurrentDate(), 0, 10)];
            }
        }
        throw new RuntimeException("No hay tipo de cambio para $divisa en esa fecha.");
    }

    private function fallo(): never
    {
        foreach ($this->servicio->getLastError() as $metodo => $error) {
            error_log("Error SOAP en $metodo: " . ($error instanceof \Throwable ? $error->getMessage() : ''));
        }
        throw new RuntimeException(self::ERROR);
    }
}
