<?php
/*
 * ServicioDivisas.php — La clase que publica servidor.php con SoapServer::setClass().
 *  - Cada método PÚBLICO es una operación del servicio; los privados no se pueden llamar desde fuera.
 *  - Sin WSDL no hay contrato de tipos: cada parámetro llega con el tipo que haya puesto el cliente
 *    (xsi:type="xsd:string", "xsd:int"...) o puede no llegar. Por eso se reciben como mixed y se validan aquí.
 *  - Los errores se comunican con SoapFault: "Client" si la culpa es de la petición, "Server" si es nuestra.
 *  - SoapServer crea un objeto nuevo en cada petición: el servicio no recuerda nada entre llamadas.
 */
// tipos estrictos
declare(strict_types=1);

// class ServicioDivisas: operaciones monedas(), fecha(), cambio() y convertir()
final class ServicioDivisas
{
    private ?TablaCambios $tabla = null;      // se lee la primera vez que hace falta

    // public function monedas(): array -> los códigos de las monedas, en orden alfabético (con EUR)
    /** @return list<string> */
    public function monedas(): array
    {
        return $this->tabla()->monedas();
    }

    // public function fecha(): string -> la fecha de los cambios (AAAA-MM-DD)
    public function fecha(): string
    {
        return $this->tabla()->fecha;
    }

    // public function cambio(mixed $moneda): float -> unidades de esa moneda por 1 euro
    public function cambio(mixed $moneda = null): float
    {
        return $this->tabla()->cambio($this->moneda($moneda));
    }

    // public function convertir(mixed $importe, mixed $de, mixed $a): float -> pasando por el euro, redondeado a 2 decimales
    public function convertir(mixed $importe = null, mixed $de = null, mixed $a = null): float
    {
        $cantidad = $this->importe($importe);
        $origen = $this->moneda($de);
        $destino = $this->moneda($a);
        return $this->tabla()->convertir($cantidad, $origen, $destino);
    }

    // private function tabla(): TablaCambios -> la tabla del día (SoapFault "Server" si no se puede leer)
    private function tabla(): TablaCambios
    {
        if ($this->tabla === null) {
            try {
                $this->tabla = cargarTabla();
            } catch (RuntimeException $error) {
                // El detalle, al registro del servidor; al cliente, un mensaje que no da pistas de cómo estamos hechos
                error_log('Servicio de divisas: ' . $error->getMessage());
                throw new SoapFault('Server', 'No se pueden leer los cambios del BCE. Inténtalo más tarde.');
            }
        }
        return $this->tabla;
    }

    // private function moneda(mixed $codigo): string -> el código en mayúsculas si está en la tabla (SoapFault "Client" si no)
    private function moneda(mixed $codigo): string
    {
        $texto = is_string($codigo) ? strtoupper(trim($codigo)) : '';
        if ($texto === '') {
            throw new SoapFault('Client', 'Falta el código de la moneda (por ejemplo, PLN).');
        }
        if (!$this->tabla()->tiene($texto)) {
            throw new SoapFault('Client', "La moneda «{$texto}» no está en la tabla de cambios del BCE.");
        }
        return $texto;
    }

    // private function importe(mixed $importe): float -> número mayor que 0 y como mucho IMPORTE_MAXIMO, con coma o punto (SoapFault "Client" si no)
    private function importe(mixed $importe): float
    {
        if (is_string($importe)) {
            // la página lo envía como texto, tal como lo escribe el usuario: "150,50"
            $importe = filter_var(str_replace(',', '.', trim($importe)), FILTER_VALIDATE_FLOAT);
        }
        if ((!is_int($importe) && !is_float($importe)) || !is_finite((float) $importe)) {   // false, null, arrays, NaN...
            throw new SoapFault('Client', 'El importe debe ser un número (por ejemplo, 150,50).');
        }
        if ($importe <= 0 || $importe > IMPORTE_MAXIMO) {
            throw new SoapFault('Client', 'El importe debe ser mayor que 0 y no puede pasar de '
                . number_format(IMPORTE_MAXIMO, 0, ',', '.') . '.');
        }
        return (float) $importe;
    }
}
