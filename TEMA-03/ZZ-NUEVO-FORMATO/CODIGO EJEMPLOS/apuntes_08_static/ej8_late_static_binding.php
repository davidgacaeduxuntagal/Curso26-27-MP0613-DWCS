<?php
/*
 * ej8_late_static_binding.php — self::, parent:: y static:: (enlace estático en tiempo de ejecución)
 * ENLACE: https://www.php.net/manual/es/language.oop5.late-static-bindings.php
 */
// #region staticself
class A
{
    public static function miFuncion(): void
    {
        echo __CLASS__, "\n";             // __CLASS__: la clase donde está ESCRITO el código
    }

    public static function conStatic(): void
    {
        static::miFuncion();              // la clase con la que se ha LLAMADO
    }

    public static function conSelf(): void
    {
        self::miFuncion();                // siempre la clase A
    }
}
class B extends A
{
    public static function miFuncion(): void
    {
        echo __CLASS__, "\n";
    }
}
B::conStatic();                           // B
B::conSelf();                             // A
// #endregion

// #region abuelo
class Abuelo
{
    public function className(): string
    {
        return __CLASS__;
    }

    public function selfName(): string
    {
        return self::className();
    }

    public function staticName(): string
    {
        return static::className();
    }
}
class Padre extends Abuelo
{
    public function parentName(): string
    {
        return parent::className();
    }

    public function className(): string
    {
        return __CLASS__;
    }
}
class Nieto extends Padre
{
    public function parentName(): string
    {
        return parent::className();
    }

    public function className(): string
    {
        return __CLASS__;
    }
}
$nieto = new Nieto();
echo $nieto->selfName(), "\n";            // Abuelo
echo $nieto->parentName(), "\n";          // Padre
echo $nieto->staticName(), "\n";          // Nieto
// #endregion

// #region abc
class X
{
    public static function miFuncion(): void
    {
        static::className();
    }

    public static function className(): void
    {
        echo __CLASS__, " ";
    }
}
class Y extends X
{
    public static function prueba(): void
    {
        X::miFuncion();                   // llamada con el nombre de la clase: "reinicia" static a X
        parent::miFuncion();              // parent:: y self:: conservan la clase de la llamada (Z)
        self::miFuncion();
    }

    public static function className(): void
    {
        echo __CLASS__, " ";
    }
}
class Z extends Y
{
    public static function className(): void
    {
        echo __CLASS__, " ";
    }
}
Z::prueba();                              // X Z Z
echo "\n";
// #endregion

// #region newstatic
abstract class Modelo
{
    protected array $datos = [];

    public static function crear(array $datos): static      // tipo de retorno static
    {
        $modelo = new static();                              // ¿Cliente? ¿Producto? Lo decide quien llama
        $modelo->datos = $datos;
        return $modelo;
    }

    public function tabla(): string
    {
        return strtolower(static::class) . 's';              // Cliente -> "clientes"
    }
}
class Cliente extends Modelo
{
}
class Producto extends Modelo
{
}
$ana = Cliente::crear(['nombre' => 'Ana']);
echo get_class($ana), " ", $ana->tabla(), "\n";              // Cliente clientes
echo get_class(Producto::crear([])), "\n";                   // Producto
// Con new self() se intentaría crear un Modelo (abstracta): Error: Cannot instantiate abstract class Modelo
// #endregion

// #region getcalled
class ClaseA
{
    public string $var = "hola";

    public static function obtenerNueva(): static
    {
        return new static();              // devuelve un objeto de la clase que llame a obtenerNueva()
    }

    public static function prueba(): void
    {
        var_dump(get_called_class());     // = static::class
    }
}
class ClaseHija extends ClaseA
{
}
$objeto1 = new ClaseA();
$objeto2 = new $objeto1();                // new con un objeto: otra instancia de su clase
var_dump($objeto1 !== $objeto2);          // bool(true): dos instancias distintas
var_dump(ClaseA::obtenerNueva() instanceof ClaseA);                     // bool(true)
var_dump(get_class(ClaseHija::obtenerNueva()));                         // string(9) "ClaseHija"
ClaseA::prueba();                         // string(6) "ClaseA"
ClaseHija::prueba();                      // string(9) "ClaseHija"
// #endregion

// #region forward
class Coche
{
    const NOMBRE = 'Coche es';

    public static function caracteristicas(string ...$palabras): void
    {
        echo static::NOMBRE, " ", implode(' ', $palabras), "\n";
    }
}
class Audi extends Coche
{
    const NOMBRE = 'Audi es';

    public static function caracteristicas(string ...$palabras): void
    {
        echo self::NOMBRE, "\n";
        // forward_static_call conserva la clase de la llamada (Audi): static::NOMBRE vale 'Audi es'
        forward_static_call(['Coche', 'caracteristicas'], 'mi', 'coche', 'favorito');
        // call_user_func, en cambio, "reinicia" la clase: static::NOMBRE vale 'Coche es'
        call_user_func(['Coche', 'caracteristicas'], 'el', 'coche', 'de mi hermano');
    }
}
Audi::caracteristicas();
// Audi es
// Audi es mi coche favorito
// Coche es el coche de mi hermano
// #endregion
