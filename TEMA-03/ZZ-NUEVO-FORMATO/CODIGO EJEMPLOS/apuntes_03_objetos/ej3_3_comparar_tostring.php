<?php
/*
 * ej3_3_comparar_tostring.php — Comparar objetos (== y ===), __toString y el operador ?->
 * ENLACE: https://www.php.net/manual/es/language.oop5.object-comparison.php
 * ENLACE: https://www.php.net/manual/es/language.oop5.magic.php#object.tostring
 */
class Producto
{
    public string $nombre = '';
}

// #region comparar
$p = new Producto();
$p->nombre = 'Samsung Galaxy A6';
$a = clone $p;
var_dump($a == $p);       // bool(true): misma clase y propiedades con los mismos valores
var_dump($a === $p);      // bool(false): no son el mismo objeto
$a = $p;                  // ahora $a y $p identifican el mismo objeto (no hace falta &)
var_dump($a === $p);      // bool(true)
// #endregion

// #region tostring
class Persona
{
    public string $nombre = '';
    public string $apellidos = '';
    public string $perfil = '';

    public function __toString(): string  // debe devolver un string
    {
        return "{$this->apellidos}, {$this->nombre}. Tu perfil es: {$this->perfil}";
    }
}
$persona = new Persona();
$persona->nombre = "Manuel";
$persona->apellidos = "Gil Gil";
$persona->perfil = "Público";
echo $persona, "\n";                      // Gil Gil, Manuel. Tu perfil es: Público
$texto = "Datos: " . $persona;            // también al concatenar o con (string) $persona
var_dump($persona instanceof Stringable); // bool(true): toda clase con __toString implementa Stringable
// #endregion

// #region nullsafe
class Direccion
{
    public function __construct(public string $ciudad)
    {
    }
}
class Cliente
{
    public function __construct(public string $nombre, public ?Direccion $direccion = null)
    {
    }
}
$conDireccion = new Cliente('Breixo', new Direccion('Vigo'));
$sinDireccion = new Cliente('Antía');
echo $conDireccion->direccion?->ciudad, "\n";               // Vigo
var_dump($sinDireccion->direccion?->ciudad);                // NULL (sin ?-> sería un aviso y null)
echo $sinDireccion->direccion?->ciudad ?? 'sin ciudad', "\n";   // sin ciudad
// #endregion
