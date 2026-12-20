<?php
/*
 * servidorSoap/servidor.php — Un servicio web SOAP SIN documento WSDL, con la clase SoapServer.
 *
 * Ofrece las operaciones de la clase Operaciones: suma, resta y saludo. Como no hay WSDL, el constructor recibe
 * null y, en las opciones, la "uri": el espacio de nombres del servicio (un identificador, no una dirección que
 * se visite). El cliente tiene que usar la misma.
 *
 * Arráncalo en su propio servidor (en una terminal, desde la carpeta servidorSoap):
 *     php -S 127.0.0.1:8000
 * y usa el cliente de la carpeta clienteSoap desde OTRO servidor o desde la terminal (lee su comentario).
 * Con Apache (XAMPP) funciona igual: http://localhost/<carpeta>/servidorSoap/servidor.php
 */
declare(strict_types=1);

class Operaciones
{
    public function resta(mixed $a, mixed $b): float
    {
        return $this->numero($a) - $this->numero($b);
    }

    public function suma(mixed $a, mixed $b): float
    {
        return $this->numero($a) + $this->numero($b);
    }

    public function saludo(mixed $texto): string
    {
        $texto = is_string($texto) ? trim($texto) : '';
        if ($texto === '') {
            // Un error del CLIENTE (datos incorrectos): SoapFault con el código "Client". El cliente la recibe como
            // una excepción SoapFault. Cualquier otra excepción no controlada rompería la respuesta.
            throw new SoapFault('Client', 'Falta el nombre de la persona a la que saludar.');
        }
        return "¡Hola $texto!";
    }

    /**
     * Comprueba que un parámetro es un número. Los parámetros son "mixed" y se validan aquí: con "float" en la firma,
     * un texto como "tres" provocaría un TypeError que llegaría al cliente como una SoapFault "Server" con un mensaje
     * técnico; así la falta es "Client" (la culpa es de la petición) y con un mensaje claro.
     * Es privado: SoapServer solo publica los métodos públicos.
     */
    private function numero(mixed $valor): float
    {
        $numero = is_scalar($valor) ? filter_var($valor, FILTER_VALIDATE_FLOAT) : false;
        if ($numero === false) {
            throw new SoapFault('Client', 'Los operandos deben ser números.');
        }
        return $numero;
    }
}

if (PHP_SAPI === 'cli') {
    echo 'Este fichero es un servicio web: arráncalo con "php -S 127.0.0.1:8000" en su carpeta.', PHP_EOL;
    return;
}

// Un aviso de PHP escrito en la salida se mezclaría con el XML de la respuesta y el cliente no la entendería:
// en un servicio, los errores van al registro (error_log), nunca a la pantalla.
ini_set('display_errors', '0');

$servidor = new SoapServer(null, ['uri' => 'urn:operaciones']);
$servidor->setClass(Operaciones::class);                       // publica los métodos públicos de la clase
$servidor->handle();                                           // lee la petición SOAP (POST) y escribe la respuesta
// NADA después de handle(): cualquier echo se añadiría al XML de la respuesta y la estropearía.
