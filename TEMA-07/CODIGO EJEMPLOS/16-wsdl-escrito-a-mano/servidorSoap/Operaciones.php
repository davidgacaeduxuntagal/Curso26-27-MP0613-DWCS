<?php
/*
 * servidorSoap/Operaciones.php — La clase con las operaciones del servicio (la misma idea que en la carpeta 15,
 * ahora en su propio fichero). La incluye servidorW.php y la publica con setClass().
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
