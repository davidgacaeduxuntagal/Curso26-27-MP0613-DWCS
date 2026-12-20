<?php
/*
 * ej5_2_final_abstract.php — Métodos y clases final y abstract
 * ENLACE: https://www.php.net/manual/es/language.oop5.final.php
 * ENLACE: https://www.php.net/manual/es/language.oop5.abstract.php
 *
 * Los errores de final y abstract los detecta PHP al compilar la clase: son "Fatal error" que no se pueden
 * capturar con try/catch. Para verlos, quita el comentario de las líneas marcadas con ERROR.
 */
// #region final
class Producto
{
    public string $codigo = 'GALAXYA6';

    final public function muestra(): void // no se puede redefinir en las clases hijas
    {
        echo "<p>" . $this->codigo . "</p>\n";
    }
}
class TV extends Producto
{
    // ERROR: Fatal error: Cannot override final method Producto::muestra()
    // public function muestra(): void { echo "<p>TV</p>"; }
}
(new TV())->muestra();                    // <p>GALAXYA6</p>  (usa el del padre)

final class Moneda                        // no se puede heredar de ella
{
}
// ERROR: Fatal error: Class Billete cannot extend final class Moneda
// class Billete extends Moneda {}
// #endregion

// #region abstract
abstract class Articulo                   // no se pueden crear objetos de ella: solo heredar
{
    public string $codigo = '';

    abstract public function muestra(): void;    // sin código: las hijas DEBEN implementarlo

    public function etiqueta(): string    // una clase abstracta puede tener métodos con código
    {
        return "[{$this->codigo}]";
    }
}
class Movil extends Articulo
{
    public function muestra(): void
    {
        echo "<p>Móvil {$this->etiqueta()}</p>\n";
    }
}
$m = new Movil();
$m->codigo = 'PIXEL9';
$m->muestra();                            // <p>Móvil [PIXEL9]</p>
try {
    $x = new Articulo();
} catch (Error $e) {
    echo $e->getMessage(), "\n";          // Cannot instantiate abstract class Articulo
}
// ERROR: una clase con un método abstracto tiene que declararse abstract. PHP 8.2 dice:
// Fatal error: Class Ordenador contains 1 abstract method and must therefore be declared abstract or
// implement the remaining methods (Ordenador::muestra)
// y PHP 8.5: Class Ordenador declares abstract method muestra() and must therefore be declared abstract
// class Ordenador { abstract public function muestra(): void; }
// ERROR: tampoco puede ser abstract y final a la vez:
// Fatal error: Cannot use the final modifier on an abstract class
// abstract final class Imposible {}
// #endregion
