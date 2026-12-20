<?php
/*
 * ej5_1_herencia.php — extends, instanceof, funciones de la herencia y redefinición de métodos
 * ENLACE: https://www.php.net/manual/es/language.oop5.inheritance.php
 */
// #region tv
class Producto
{
    public string $codigo = '';
    public string $nombre = '';
    public string $nombreCorto = '';
    public float $pvp = 0.0;

    public function muestra(): void
    {
        echo "<p>" . $this->codigo . "</p>\n";
    }
}
class TV extends Producto                 // TV hereda todo lo public y protected de Producto
{
    public int $pulgadas = 0;
    public string $tecnologia = '';

    public function muestra(): void       // redefine (override) el método del padre
    {
        echo "<p>" . $this->pulgadas . " pulgadas</p>\n";
    }
}
$t = new TV();
$t->codigo = 'LG55';                      // propiedad heredada
$t->pulgadas = 55;
$t->muestra();                            // <p>55 pulgadas</p>
if ($t instanceof Producto) {
    echo "Una TV también es un Producto\n";   // Una TV también es un Producto
}
// #endregion

// #region funciones
echo get_parent_class($t), "\n";          // Producto
var_dump(is_subclass_of($t, 'Producto'));            // bool(true)  (con un objeto)
var_dump(is_subclass_of('TV', 'Producto'));          // bool(true)  (o con el nombre de una clase)
var_dump(is_subclass_of('Producto', 'Producto'));    // bool(false) (una clase no es subclase de sí misma)
var_dump(get_parent_class(new Producto()));          // bool(false): no tiene padre
// #endregion

// #region perro
class Perro
{
    public string $nombre = "Rudolf";

    public function ladrar(): void
    {
        print "Guau!\n";
    }
}
class Bulldog extends Perro
{
    public function ladrar(): void
    {
        print "Woof!\n";
    }
}
$cachorro = new Bulldog();                // instancia de la clase hija
$cachorro->nombre = "Jeffrey";            // propiedad heredada del padre
echo $cachorro->nombre, "\n";             // Jeffrey
$cachorro->ladrar();                      // Woof! (ha redefinido ladrar())
// #endregion

// #region parent
class Chihuahua extends Perro
{
    public function ladrar(): void
    {
        parent::ladrar();                 // primero lo que hace el padre...
        print "(muy agudo)\n";            // ...y después lo propio
    }
}
(new Chihuahua())->ladrar();              // Guau! (muy agudo)
// #endregion
