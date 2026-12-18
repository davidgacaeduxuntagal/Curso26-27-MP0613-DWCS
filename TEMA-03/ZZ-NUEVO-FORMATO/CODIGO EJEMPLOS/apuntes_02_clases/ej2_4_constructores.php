<?php
/*
 * ej2_4_constructores.php — Constructores, destructores, promoción de propiedades y métodos de fábrica
 * ENLACE: https://www.php.net/manual/es/language.oop5.decon.php
 */
// #region persona
class Persona
{
    private string $nombre = '';
    private string $perfil = '';

    public function __construct()
    {
        $this->perfil = "Público";        // con $this->: sin él, $perfil sería una variable local
    }

    public function getPerfil(): string
    {
        return $this->perfil;
    }
}
// Creamos $persona1, que tiene inicializada su propiedad $perfil a "Público"
$persona1 = new Persona();
echo $persona1->getPerfil(), "\n";        // Público
// #endregion

// #region persona2
class Persona2
{
    private string $nombre;
    private string $perfil;

    public function __construct(string $n, string $p)
    {
        $this->nombre = $n;
        $this->perfil = $p;
    }
}
// Creamos un objeto de la clase Persona2 e inicializamos sus propiedades
// Fíjate en que ya NO podemos usar new Persona2(), ya que el constructor espera dos parámetros
$persona2 = new Persona2("Juan", "Privado");
var_dump($persona2);
// object(Persona2)#2 (2) { ["nombre":"Persona2":private]=> string(4) "Juan" ["perfil":"Persona2":private]=> string(7) "Privado" }
try {
    $otra = new Persona2();
} catch (ArgumentCountError $e) {
    echo get_class($e), ": ", strstr($e->getMessage(), ',', true), "\n";
    // ArgumentCountError: Too few arguments to function Persona2::__construct()
}
// #endregion

// #region funcgetargs
// Simular varios constructores con func_num_args() y func_get_arg() (la forma antigua)
class Persona3
{
    private ?string $nombre = null;
    private ?string $perfil = null;

    public function __construct()
    {
        $num = func_num_args();           // número de argumentos recibidos
        switch ($num) {
            case 0:
                break;
            case 1:
                $this->nombre = func_get_arg(0);   // los argumentos empiezan a contar por 0
                break;
            case 2:
                $this->nombre = func_get_arg(0);
                $this->perfil = func_get_arg(1);
        }
    }
}
$persona1 = new Persona3();
$persona2 = new Persona3("Alicia");
$persona3 = new Persona3("Alicia", "Público");
print_r($persona3);   // Persona3 Object ( [nombre:Persona3:private] => Alicia [perfil:Persona3:private] => Público )
// #endregion

// #region pordefecto
// La forma moderna: parámetros con valor por defecto, tipos y argumentos con nombre
class Persona4
{
    public function __construct(
        private ?string $nombre = null,   // promoción de propiedades (PHP 8.0): declara y asigna
        private string $perfil = 'Público',
    ) {
    }

    public function __toString(): string
    {
        return ($this->nombre ?? 'Anónimo') . " ({$this->perfil})";
    }
}
echo new Persona4(), "\n";                          // Anónimo (Público)
echo new Persona4("Alicia"), "\n";                  // Alicia (Público)
echo new Persona4(perfil: "Privado"), "\n";         // Anónimo (Privado)   (argumento con nombre)
// #endregion

// #region destructor
class Producto
{
    private static int $numProductos = 0;
    private string $codigo;

    public function __construct(string $codigo)
    {
        $this->codigo = $codigo;          // ¡$this->codigo, no $this->$codigo!
        self::$numProductos++;
    }

    public function __destruct()
    {
        self::$numProductos--;
        echo "Se destruye el producto {$this->codigo}\n";
    }

    public static function cuantos(): int
    {
        return self::$numProductos;
    }
}
$p = new Producto('GALAXYS');
$q = new Producto('IPADAIR');
echo Producto::cuantos(), "\n";           // 2
$p = null;                                // ya no queda ninguna variable que apunte al objeto: Se destruye el producto GALAXYS
echo Producto::cuantos(), "\n";           // 1
// #endregion

// #region newself
class Comunicacion
{
    public string $saludo = "Hola!";

    public function __construct()
    {
        echo $this->saludo, "\n";         // el constructor muestra un saludo cada vez que se crea un objeto
    }

    public function saludar(): self
    {
        return new self();                // crea otro objeto de la misma clase
    }
}
$obj = new Comunicacion();                // Hola!
$obj->saludar();                          // Hola!
// #endregion

// #region fabrica
// Métodos de fábrica (constructores con nombre): varias formas de crear un objeto
final class Temperatura
{
    private function __construct(private float $celsius)   // privado: hay que usar las fábricas
    {
    }

    public static function desdeCelsius(float $grados): self
    {
        return new self($grados);
    }

    public static function desdeFahrenheit(float $grados): self
    {
        return new self(($grados - 32) * 5 / 9);
    }

    public function celsius(): float
    {
        return round($this->celsius, 1);
    }
}
$fiebre = Temperatura::desdeFahrenheit(98.6);
echo $fiebre->celsius(), " ºC\n";         // 37 ºC
// #endregion
echo "Fin del script\n";                  // al terminar se destruyen los objetos que quedan: Se destruye el producto IPADAIR
