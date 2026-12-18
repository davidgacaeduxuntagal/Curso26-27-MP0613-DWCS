<?php
/*
 * ej2_1_crear_clase.php — Declarar una clase, crear objetos y acceder a sus miembros
 * ENLACE: https://www.php.net/manual/es/language.oop5.basic.php
 */
// #region producto
require_once __DIR__ . '/Producto.php';   // la clase tiene que estar declarada antes de usar new

$p = new Producto();                      // instanciar: crear un objeto de la clase
$p->nombre = 'Samsung Galaxy A6';         // el $ va solo delante del objeto, no de la propiedad
$p->pvp = 239.99;
$p->muestra();                            // <p></p>  (el código vale '' por defecto)
echo $p->nombre, "\n";                    // Samsung Galaxy A6
// #endregion

// #region nombreclase
class NombreClase
{
    // Declaración de una propiedad, con su valor por defecto
    public string $variable = 'Un valor cualquiera';

    // Declaración de un método
    public function mostrarVariable(): void
    {
        echo $this->variable, "\n";      // $this: el objeto sobre el que se llama al método
    }
}
$obj = new NombreClase();
$obj->mostrarVariable();                  // Un valor cualquiera
// #endregion

// #region dinamica
// El nombre de la clase puede estar en una variable
$nombreDeClase = 'NombreClase';
$objeto1 = new NombreClase;               // sin paréntesis también vale si no hay argumentos
$objeto2 = new $nombreDeClase();          // new NombreClase()
echo get_class($objeto2), "\n";           // NombreClase
echo NombreClase::class, "\n";            // NombreClase (el nombre de la clase como cadena)
// #endregion

// #region mismonombre
// Las propiedades y los métodos están en espacios de nombres distintos: pueden llamarse igual
class ClasePrueba
{
    public string $prueba = "Esto es una propiedad";
    public ?Closure $saludo = null;

    public function prueba(): string
    {
        return "Esto es un método";
    }
}
$a = new ClasePrueba();
echo $a->prueba, "\n";                    // Esto es una propiedad
echo $a->prueba(), "\n";                  // Esto es un método
// Una función anónima guardada en una propiedad se llama con paréntesis alrededor de la propiedad
$a->saludo = fn() => "¡HOLA!";
echo ($a->saludo)(), "\n";                // ¡HOLA!   ($a->saludo() buscaría un MÉTODO saludo)
// #endregion

// #region composicion
// Una propiedad puede contener otro objeto
class ClaseA
{
    public ?ClaseB $variable = null;
}
class ClaseB
{
    public function unaFuncion(): void
    {
        echo "Hola\n";
    }
}
$a = new ClaseA();
$a->variable = new ClaseB();
$a->variable->unaFuncion();               // Hola
// #endregion
