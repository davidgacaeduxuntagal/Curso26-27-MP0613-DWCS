<?php
/*
 * ej2_2_visibilidad.php — public, private y protected; getters y setters
 * ENLACE: https://www.php.net/manual/es/language.oop5.visibility.php
 */
// #region setter
class Producto
{
    private string $codigo = '';
    public string $nombre = '';

    // Códigos ya usados (en una aplicación real se consultaría la base de datos)
    private static array $codigosUsados = ['GALAXYA6', 'IPADAIR'];

    public function setCodigo(string $nuevoCodigo): bool
    {
        if (self::noExisteCodigo($nuevoCodigo)) {   // controlamos el valor antes de asignarlo
            $this->codigo = $nuevoCodigo;
            return true;
        }
        return false;
    }

    public function getCodigo(): string
    {
        return $this->codigo;
    }

    private static function noExisteCodigo(string $codigo): bool
    {
        return !in_array($codigo, self::$codigosUsados, true);
    }
}
$p = new Producto();
var_dump($p->setCodigo('GALAXYA6'));      // bool(false): ya existe
var_dump($p->setCodigo('PIXEL9'));        // bool(true)
echo $p->getCodigo(), "\n";               // PIXEL9
// #endregion

// #region perro
class Perro
{
    private string $nombre = '';

    public function ladrar(): void
    {
        print "Guau!\n";
    }

    public function setNombre(string $nombre): void
    {
        $this->nombre = $nombre;
    }

    public function getNombre(): string
    {
        return $this->nombre;
    }
}
$cachorro = new Perro();
try {
    $cachorro->nombre = "BunBuns";       // desde fuera de la clase no se puede
} catch (Error $e) {
    echo get_class($e), ": ", $e->getMessage(), "\n";   // Error: Cannot access private property Perro::$nombre
}
$cachorro->setNombre("Chicken");
echo $cachorro->getNombre(), "\n";        // Chicken
// #endregion

// #region protected
class Mascota
{
    protected string $nombre = '';

    protected function ladrar(): string
    {
        return "Guau!";
    }
}
class Bulldog extends Mascota
{
    public function ladrarBulldog(): string
    {
        return $this->ladrar();           // la clase hija SÍ puede usar lo protected del padre
    }

    public function setNombre(string $nombre): void
    {
        $this->nombre = $nombre;
    }

    public function getNombre(): string
    {
        return $this->nombre;
    }
}
$cachorro = new Bulldog();
echo $cachorro->ladrarBulldog(), "\n";    // Guau!
try {
    $cachorro->ladrar();                  // desde fuera, no
} catch (Error $e) {
    echo $e->getMessage(), "\n";          // Call to protected method Mascota::ladrar() from global scope
}
$cachorro->setNombre("Hunky");
echo $cachorro->getNombre(), "\n";        // Hunky
// #endregion

// #region privadoheredado
// Lo private del padre no existe para la hija: escribir esa propiedad desde fuera CREARÍA una propiedad
// dinámica nueva (aviso Deprecated desde PHP 8.2; error en PHP 9). Por eso aquí la propiedad es protected
// o se usa un setter.
class Gato
{
    private string $nombre = 'sin nombre';
}
class Persa extends Gato
{
}
$minino = new Persa();
set_error_handler(function (int $nivel, string $mensaje): bool {
    echo "Aviso capturado: $mensaje\n";   // Creation of dynamic property Persa::$nombre is deprecated
    return true;
});
$minino->nombre = "Misi";
restore_error_handler();
// #endregion
