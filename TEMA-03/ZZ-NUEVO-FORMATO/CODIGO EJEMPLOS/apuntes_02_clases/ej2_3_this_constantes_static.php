<?php
/*
 * ej2_3_this_constantes_static.php — $this, constantes de clase y miembros estáticos
 * ENLACE: https://www.php.net/manual/es/language.oop5.constants.php
 * ENLACE: https://www.php.net/manual/es/language.oop5.static.php
 */
// #region persona
class Persona
{
    private string $nombre = '';
    private string $perfil = '';

    public function getNombre(): string
    {
        return $this->nombre;
    }

    public function setNombre(string $n): void
    {
        $this->nombre = $n;
    }

    public function saludo(): void
    {
        // Fíjate en cómo hacemos referencia al método getNombre: también con $this->
        echo "Hola {$this->getNombre()}, buenos días\n";
    }
}
$persona1 = new Persona();
$persona1->setNombre("Luis");
$persona1->saludo();                      // Hola Luis, buenos días
// #endregion

// #region thisestatico
class ClaseA
{
    public function funcionA(): void
    {
        // get_class devuelve el nombre de la clase de un objeto
        echo '$this está definido, su clase es: ' . get_class($this) . "\n";
    }
}
$a = new ClaseA();
$a->funcionA();                           // $this está definido, su clase es: ClaseA
try {
    ClaseA::funcionA();                   // llamar de forma estática a un método NO estático
} catch (Error $e) {
    echo $e->getMessage(), "\n";          // Non-static method ClaseA::funcionA() cannot be called statically
}
// #endregion

// #region constantes
class DB
{
    const USUARIO = 'gestor';             // sin $; por convenio, en mayúsculas
    public const PUERTO = 3306;           // pueden llevar visibilidad (PHP 7.1)
    private const CLAVE = 'secreto';      // solo se ve dentro de la clase

    public function dsn(): string
    {
        return 'mysql:host=localhost;port=' . self::PUERTO;   // dentro de la clase: self::
    }
}
echo DB::USUARIO, "\n";                   // gestor (no hace falta ningún objeto)
echo (new DB())->dsn(), "\n";             // mysql:host=localhost;port=3306
// #endregion

// #region constantes4
class ClaseConst
{
    const EJEMPLO = 'valor invariable';

    public function mostrarConstante(): void
    {
        echo self::EJEMPLO, "\n";
    }
}
// 4 formas de acceder a la constante EJEMPLO
echo ClaseConst::EJEMPLO, "\n";           // FORMA 1: valor invariable
$clase = "ClaseConst";
echo $clase::EJEMPLO, "\n";               // FORMA 2: con el nombre de la clase en una variable
$objeto = new ClaseConst();
$objeto->mostrarConstante();              // FORMA 3: desde un método, con self::
echo $objeto::EJEMPLO, "\n";              // FORMA 4: a partir de un objeto
// También se pueden definir con heredoc y nowdoc
class Perro
{
    const LADRIDO = <<<HEY
        GUAU!
        HEY;
}
echo Perro::LADRIDO, "\n";                // GUAU!
// #endregion

// #region static
class Producto
{
    private static int $numProductos = 0;    // una sola para toda la clase

    public static function nuevoProducto(): void
    {
        self::$numProductos++;            // dentro de la clase: self:: (con el $)
    }

    public static function getNumProductos(): int
    {
        return self::$numProductos;
    }
}
Producto::nuevoProducto();               // los métodos estáticos se llaman con la clase y ::
Producto::nuevoProducto();
echo Producto::getNumProductos(), "\n";   // 2
// #endregion

// #region miclase
class MiClase
{
    public static string $miEstatica = "Esta es mi variable estática";

    public static function miMetodo(): string
    {
        return "Hola, este es mi método";     // en un método estático NO existe $this
    }

    public function mostrarMiEstatica(): string
    {
        return self::$miEstatica;
    }
}
echo MiClase::miMetodo(), "\n";           // Forma recomendada: Hola, este es mi método
$miclase = new MiClase();
echo $miclase->miMetodo(), "\n";          // también se puede llamar desde un objeto (mejor no hacerlo)
$clase = "MiClase";
echo $clase::miMetodo(), "\n";            // con el nombre de la clase en una variable
echo MiClase::$miEstatica, "\n";          // Esta es mi variable estática
echo $miclase->mostrarMiEstatica(), "\n"; // Esta es mi variable estática
echo $miclase::$miEstatica, "\n";         // Esta es mi variable estática
// En cambio, $miclase->miEstatica NO es la propiedad estática: PHP avisa (Notice: Accessing static
// property MiClase::$miEstatica as non static) y devuelve null (Warning: Undefined property)
// #endregion
