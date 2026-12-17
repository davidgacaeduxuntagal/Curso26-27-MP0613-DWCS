<?php
/*
 * TablaCambios.php — Los cambios de referencia del día, leídos del XML del Banco Central Europeo.
 *
 * Así es el XML (eurofxref-daily.xml): dos espacios de nombres, gesmes (con prefijo) y el del BCE
 * (POR DEFECTO, sin prefijo: los <Cube> están en él aunque no lo parezca).
 *
 *   <gesmes:Envelope xmlns:gesmes="http://www.gesmes.org/xml/2002-08-01"
 *                    xmlns="http://www.ecb.int/vocabulary/2002-08-01/eurofxref">
 *     <gesmes:subject>Reference rates</gesmes:subject>
 *     <gesmes:Sender><gesmes:name>European Central Bank</gesmes:name></gesmes:Sender>
 *     <Cube>
 *       <Cube time="2026-12-14">                       el cubo del día: atributo time
 *         <Cube currency="USD" rate="1.0754"/>         un cubo por moneda: 1 EUR = 1,0754 USD
 *         ...
 */
// tipos estrictos
declare(strict_types=1);

// class TablaCambios: fecha, emisor y cambios (código => unidades de esa moneda por 1 euro)
final class TablaCambios
{
    // constructor privado (las tablas se crean con TablaCambios::desdeXml())
    /** @param array<string, float> $cambios */
    private function __construct(
        public readonly string $fecha,
        public readonly string $emisor,
        private readonly array $cambios,
    ) {
    }

    // public static function desdeXml(string $xml): self -> lee el XML con SimpleXML (RuntimeException si no vale)
    public static function desdeXml(string $xml): self
    {
        // 1) analizar el texto: con libxml_use_internal_errors(true) un XML roto no llena la página de avisos
        $anterior = libxml_use_internal_errors(true);
        $raiz = simplexml_load_string($xml);
        libxml_clear_errors();
        libxml_use_internal_errors($anterior);
        if ($raiz === false) {
            throw new RuntimeException('El XML de los cambios no está bien formado.');
        }

        // 2) el emisor está en el espacio de nombres gesmes: children(NS_GESMES) para llegar a <gesmes:Sender>
        $emisor = trim((string) $raiz->children(NS_GESMES)->Sender->name);

        // 3) el cubo del día, con XPath: hay que registrar un prefijo para el espacio de nombres por defecto
        $raiz->registerXPathNamespace('bce', NS_BCE);
        $dias = $raiz->xpath('//bce:Cube[@time]');
        if (!is_array($dias) || $dias === []) {
            throw new RuntimeException('El XML no tiene el cubo con la fecha (time).');
        }
        $dia = $dias[0];
        $fecha = (string) $dia['time'];                              // los atributos sin prefijo: como un array
        if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $fecha) !== 1) {
            throw new RuntimeException('La fecha de los cambios no es válida.');
        }

        // 4) un cubo por moneda: children(NS_BCE) recorre los <Cube> hijos; currency y rate son atributos.
        //    ¡Trampa! Después de children(NS_BCE), $cubo['currency'] busca el atributo EN ESE espacio de nombres,
        //    y los atributos sin prefijo no tienen ninguno: sale "". attributes() sin argumentos sí los encuentra.
        $cambios = ['EUR' => 1.0];                                   // el euro no viene: 1 EUR = 1 EUR
        foreach ($dia->children(NS_BCE) as $cubo) {
            $atributos = $cubo->attributes();
            $codigo = (string) $atributos['currency'];
            $cambio = (float) (string) $atributos['rate'];           // primero a texto y después a número
            if (preg_match('/^[A-Z]{3}$/', $codigo) === 1 && $cambio > 0) {
                $cambios[$codigo] = $cambio;
            }
        }
        if (count($cambios) === 1) {
            throw new RuntimeException('El XML no trae ningún cambio.');
        }
        ksort($cambios);                                             // por código: AUD, BRL, CAD...
        return new self($fecha, $emisor, $cambios);
    }

    // public function cambios(): array -> todos los cambios: código => unidades por 1 euro
    /** @return array<string, float> */
    public function cambios(): array
    {
        return $this->cambios;
    }

    // public function monedas(): array -> lista de códigos, en orden alfabético (con EUR)
    /** @return list<string> */
    public function monedas(): array
    {
        return array_keys($this->cambios);
    }

    // public function tiene(string $codigo): bool -> ¿está esa moneda en la tabla?
    public function tiene(string $codigo): bool
    {
        return isset($this->cambios[$codigo]);
    }

    // public function cambio(string $codigo): float -> unidades de esa moneda por 1 euro
    public function cambio(string $codigo): float
    {
        return $this->cambios[$codigo] ?? throw new OutOfBoundsException("No hay cambio para $codigo.");
    }

    // public function convertir(float $importe, string $de, string $a): float -> pasando por el euro, redondeado a céntimos
    public function convertir(float $importe, string $de, string $a): float
    {
        $euros = $importe / $this->cambio($de);                      // 100 PLN / 4,4663 = 22,3898... EUR (sin redondear)
        return round($euros * $this->cambio($a), 2);                 // 22,3898... * 368,15 = 8.242,84 HUF (se redondea al final)
    }
}
