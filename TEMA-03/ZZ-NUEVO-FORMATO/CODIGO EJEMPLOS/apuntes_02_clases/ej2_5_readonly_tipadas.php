<?php
/*
 * ej2_5_readonly_tipadas.php — Encapsular de verdad: propiedades tipadas, readonly y propiedades dinámicas
 * ENLACE: https://www.php.net/manual/es/language.oop5.properties.php#language.oop5.properties.readonly-properties
 */
// #region cuenta
class CuentaBancaria
{
    public const COMISION_RETIRADA = 0.50;
    private float $saldo = 0.0;

    public function __construct(private string $titular, private readonly string $iban)
    {
    }

    public function getSaldo(): float               // getter: permite leer
    {
        return $this->saldo;
    }

    public function ingresar(float $importe): void   // en lugar de un setSaldo, operaciones con sentido
    {
        if ($importe <= 0) {
            throw new InvalidArgumentException('El importe debe ser positivo');
        }
        $this->saldo += $importe;
    }

    public function retirar(float $importe): void
    {
        $total = $importe + self::COMISION_RETIRADA;
        if ($total > $this->saldo) {
            throw new RuntimeException('Saldo insuficiente');
        }
        $this->saldo -= $total;
    }
}
$cuenta = new CuentaBancaria('Uxía Lema', 'ES12 3456 7890 1234 5678 9012');
$cuenta->ingresar(100);
$cuenta->retirar(20);
echo $cuenta->getSaldo(), "\n";           // 79.5
try {
    $cuenta->retirar(500);
} catch (RuntimeException $e) {
    echo $e->getMessage(), "\n";          // Saldo insuficiente
}
// #endregion

// #region dinero
final class Dinero
{
    public function __construct(public readonly float $cantidad, public readonly string $moneda = 'EUR')
    {
    }

    public function sumar(Dinero $otro): Dinero
    {
        return new Dinero(round($this->cantidad + $otro->cantidad, 2), $this->moneda);   // un objeto nuevo
    }
}
$precio = new Dinero(19.99);
$total = $precio->sumar(new Dinero(5.01));
echo $total->cantidad, " ", $total->moneda, "\n";   // 25 EUR   (readonly public: se lee sin getter)
try {
    $precio->cantidad = 0;
} catch (Error $e) {
    echo $e->getMessage(), "\n";          // Cannot modify readonly property Dinero::$cantidad
}
// #endregion

// #region sininicializar
class Alumno
{
    public string $nombre;                // tipada y sin valor por defecto: "sin inicializar"
}
$alumno = new Alumno();
try {
    echo $alumno->nombre;
} catch (Error $e) {
    echo $e->getMessage(), "\n";          // Typed property Alumno::$nombre must not be accessed before initialization
}
// #endregion

// #region readonlyclass
// PHP 8.2: una clase readonly hace readonly todas sus propiedades
readonly class Coordenadas
{
    public function __construct(public float $latitud, public float $longitud)
    {
    }
}
$vigo = new Coordenadas(42.2406, -8.7207);
echo "$vigo->latitud, $vigo->longitud\n"; // 42.2406, -8.7207
// #endregion

// #region dinamicas
// Propiedades dinámicas: escribir en una propiedad no declarada
class Articulo
{
    public string $nombre = '';
}
$art = new Articulo();
set_error_handler(function (int $nivel, string $mensaje): bool {
    echo "Aviso: $mensaje\n";             // Creation of dynamic property Articulo::$nombree is deprecated
    return true;
});
$art->nombree = 'Teclado';                // ¡una errata! PHP 8.2 avisa; antes se creaba en silencio
restore_error_handler();

// stdClass (la que crea json_decode) sí admite propiedades dinámicas, igual que las clases con el atributo
// #[AllowDynamicProperties]
$o = new stdClass();
$o->nombre = 'Ratón';
$o->precio = 19.95;
echo json_encode($o), "\n";               // {"nombre":"Rat\u00f3n","precio":19.95}

#[AllowDynamicProperties]
class Configuracion
{
}
$conf = new Configuracion();
$conf->tema = 'oscuro';                   // sin aviso
echo $conf->tema, "\n";                   // oscuro
// #endregion
