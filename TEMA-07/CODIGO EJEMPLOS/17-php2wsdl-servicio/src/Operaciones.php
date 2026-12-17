<?php
/*
 * src/Operaciones.php — La clase del servicio, comentada para que php2wsdl genere el WSDL.
 *
 * php2wsdl lee los comentarios PHPDoc (/** ... *\/) de los métodos públicos:
 *   - la primera línea es la descripción de la operación (va a <documentation> del WSDL: no la dejes vacía);
 *   - @soap marca los métodos que se publican (con generateWSDL(true), solo esos);
 *   - @param y @return dan los tipos de XML Schema: int, float, string, bool, string[] (array)...
 * Los tipos de la firma de PHP no los mira: el WSDL dice float aunque el parámetro sea mixed (se valida dentro,
 * ver numero()). Los comentarios y el código tienen que decir lo mismo de lo que se recibe y se devuelve.
 * Con Composer, la clase NO carga el autoload: lo carga el script que la usa (servidor.php, generarwsdl.php).
 */
declare(strict_types=1);

namespace Clases;

use SoapFault;

class Operaciones
{
    /**
     * Resta dos números.
     *
     * @soap
     * @param float $a
     * @param float $b
     * @return float
     */
    public function resta(mixed $a, mixed $b): float
    {
        return $this->numero($a) - $this->numero($b);
    }

    /**
     * Suma dos números.
     *
     * @soap
     * @param float $a
     * @param float $b
     * @return float
     */
    public function suma(mixed $a, mixed $b): float
    {
        return $this->numero($a) + $this->numero($b);
    }

    /**
     * Devuelve un saludo para la persona indicada.
     *
     * @soap
     * @param string $texto
     * @return string
     */
    public function saludo(mixed $texto): string
    {
        $texto = is_string($texto) ? trim($texto) : '';
        if ($texto === '') {
            throw new SoapFault('Client', 'Falta el nombre de la persona a la que saludar.');
        }
        return "¡Hola $texto!";
    }

    /**
     * Este método es público pero no lleva @soap: no aparece en el WSDL.
     */
    public function interno(): string
    {
        return 'no publicado';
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
