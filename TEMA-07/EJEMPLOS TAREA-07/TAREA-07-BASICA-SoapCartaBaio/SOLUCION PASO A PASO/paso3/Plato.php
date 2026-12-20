<?php
/*
 * TAREA-07 BÁSICA: La carta del Bar Baio por SOAP
 *  - Plato.php: la clase PHP del tipo complejo "Plato" del WSDL. La usan el servidor (para crear los platos
 *    que devuelve) y el cliente (con 'classmap', SoapClient crea objetos Plato en lugar de stdClass).
 *  - Las propiedades se llaman IGUAL que los elementos de <xsd:complexType name="Plato"> y son públicas.
 *    SoapClient crea el objeto SIN llamar al constructor: por eso todas tienen un valor por defecto.
 */
declare(strict_types=1);

// clase Plato con las propiedades del tipo Plato del WSDL: codigo, nombre, precio, alergeno (lista) y disponible
class Plato
{
    public string $codigo = '';
    public string $nombre = '';
    public float $precio = 0.0;
    /** @var string[] cada elemento <alergeno> del XML (puede haber 0, 1 o varios) */
    public array $alergeno = [];
    public bool $disponible = true;

    // public static function desdeArray(array $datos): Plato -> crear un plato con los datos de carta.json
    public static function desdeArray(array $datos): Plato
    {
        $plato = new Plato();
        $plato->codigo = (string) $datos['codigo'];
        $plato->nombre = (string) $datos['nombre'];
        $plato->precio = (float) $datos['precio'];
        $plato->alergeno = $datos['alergenos'] ?? [];         // en el JSON se llama "alergenos"
        $plato->disponible = (bool) $datos['disponible'];
        return $plato;
    }

    // public function precioFormateado(): string -> 14.5 => "14,50 €" (con formatoEuros() de funciones.php)
    public function precioFormateado(): string
    {
        return formatoEuros($this->precio);
    }

    // public function alergenosTexto(): string -> "gluten, lácteos, huevo" o "sin alérgenos"
    public function alergenosTexto(): string
    {
        return $this->alergeno === [] ? 'sin alérgenos' : implode(', ', $this->alergeno);
    }
}
