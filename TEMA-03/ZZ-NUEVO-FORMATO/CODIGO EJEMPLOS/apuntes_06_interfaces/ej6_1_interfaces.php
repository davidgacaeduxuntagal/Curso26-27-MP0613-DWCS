<?php
/*
 * ej6_1_interfaces.php — Definir e implementar interfaces
 * ENLACE: https://www.php.net/manual/es/language.oop5.interfaces.php
 */
// #region imuestra
interface iMuestra
{
    const FORMATO = 'html';               // una interfaz puede tener constantes, pero no propiedades normales

    public function muestra(): void;      // solo la declaración: métodos públicos y sin código
}

class Producto
{
    public function __construct(public string $codigo = '')
    {
    }
}

class TV extends Producto implements iMuestra, Countable   // una clase padre y varias interfaces
{
    public int $pulgadas = 0;
    private array $accesorios = [];

    public function muestra(): void       // obligatorio por iMuestra
    {
        echo "<p>" . $this->pulgadas . " pulgadas</p>\n";
    }

    public function anadirAccesorio(string $accesorio): void
    {
        $this->accesorios[] = $accesorio;
    }

    public function count(): int          // obligatorio por Countable
    {
        return count($this->accesorios);
    }
}
$t = new TV('LG55');
$t->pulgadas = 55;
$t->anadirAccesorio('Mando');
$t->anadirAccesorio('Soporte de pared');
$t->muestra();                            // <p>55 pulgadas</p>
echo count($t), " accesorios\n";          // 2 accesorios (count() llama al método count de la clase)
var_dump($t instanceof iMuestra, $t instanceof Countable);   // bool(true) bool(true)
echo TV::FORMATO, "\n";                   // html (las constantes de la interfaz se heredan)
// #endregion

// #region falta
// Si la clase no implementa todos los métodos de la interfaz, PHP no la compila (mensaje de PHP 8.2):
// Fatal error: Class Radio contains 1 abstract method and must therefore be declared abstract or
// implement the remaining methods (iMuestra::muestra)
// class Radio implements iMuestra {}
// #endregion

// #region herencia
// Una interfaz puede heredar de otras (y de varias a la vez)
interface Vendible
{
    public function precio(): float;
}
interface Ofertable extends Vendible
{
    public function precioOferta(float $descuento): float;
}
class Movil implements Ofertable
{
    public function __construct(private float $pvp)
    {
    }

    public function precio(): float
    {
        return $this->pvp;
    }

    public function precioOferta(float $descuento): float
    {
        return round($this->pvp * (1 - $descuento), 2);
    }
}
$m = new Movil(300);
echo $m->precioOferta(0.15), "\n";        // 255
var_dump($m instanceof Vendible);         // bool(true)
print_r(class_implements($m));            // [Ofertable => Ofertable, Vendible => Vendible]
// #endregion

// #region funciones
var_dump(interface_exists('iMuestra'));   // bool(true)
$propias = array_filter(get_declared_interfaces(), fn($i) => in_array($i, ['iMuestra', 'Vendible', 'Ofertable']));
print_r(array_values($propias));          // [iMuestra, Vendible, Ofertable]
// #endregion
