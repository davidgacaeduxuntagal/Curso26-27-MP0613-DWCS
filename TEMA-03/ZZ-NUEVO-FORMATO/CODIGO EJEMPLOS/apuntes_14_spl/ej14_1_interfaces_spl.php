<?php
/*
 * ej14_1_interfaces_spl.php — Objetos que se usan como arrays y se recorren con foreach:
 *                             ArrayAccess, Iterator e IteratorAggregate
 * ENLACE: https://www.php.net/manual/es/class.arrayaccess.php
 * ENLACE: https://www.php.net/manual/es/class.iterator.php
 * ENLACE: https://www.php.net/manual/es/class.iteratoraggregate.php
 */
// #region arrayaccess
class Animales implements ArrayAccess
{
    protected array $animales = [];
    public string $lugar = '';

    public function offsetExists(mixed $indice): bool          // isset($obj[...])
    {
        return isset($this->animales[$indice]);
    }

    public function offsetGet(mixed $indice): mixed            // $obj[...]
    {
        return $this->animales[$indice] ?? null;
    }

    public function offsetSet(mixed $clave, mixed $valor): void  // $obj[...] = ... y $obj[] = ...
    {
        if ($clave === null) {            // $obj[] = ... llega con la clave null
            $this->animales[] = $valor;
        } else {
            $this->animales[$clave] = $valor;
        }
    }

    public function offsetUnset(mixed $indice): void           // unset($obj[...])
    {
        unset($this->animales[$indice]);
    }

    public function getAnimales(): array
    {
        return $this->animales;
    }
}
$animal = new Animales();
$animal->lugar = "Asia y Oceanía";        // propiedades y métodos normales...
$animal[] = "Oso panda";                  // ...y además sintaxis de array
$animal[] = "Koala";
$animal['mascota'] = "Gato";
var_dump(isset($animal['mascota']));      // bool(true)
unset($animal['mascota']);
echo implode(', ', $animal->getAnimales()), "\n";   // Oso panda, Koala
// #endregion

// #region iterator
class AnimalesIterador implements Iterator
{
    protected int $posicion = 0;          // puntero que indica la posición actual
    protected array $animales = ["Perro", "Gato", "Oso", "León"];

    public function rewind(): void        // vuelve al principio (al empezar el foreach)
    {
        echo "rewind ";
        $this->posicion = 0;
    }

    public function valid(): bool         // ¿hay un elemento en la posición actual?
    {
        echo "valid ";
        return isset($this->animales[$this->posicion]);
    }

    public function current(): mixed      // el valor actual
    {
        echo "current ";
        return $this->animales[$this->posicion];
    }

    public function key(): mixed          // la clave actual
    {
        echo "key ";
        return $this->posicion;
    }

    public function next(): void          // avanza a la siguiente posición
    {
        echo "next\n";
        ++$this->posicion;
    }
}
foreach (new AnimalesIterador() as $clave => $valor) {
    echo "→ $clave:$valor | ";
}
echo "\n";
// rewind valid current key → 0:Perro | next
// valid current key → 1:Gato | next
// valid current key → 2:Oso | next
// valid current key → 3:León | next
// valid
// #endregion

// #region aggregate
class AnimalesAgregado implements IteratorAggregate
{
    protected array $animales = ["Perro", "Gato", "Oso", "León"];

    public function getIterator(): Iterator    // devuelve un iterador "externo" que hace el trabajo
    {
        return new ArrayIterator($this->animales);
    }
}
foreach (new AnimalesAgregado() as $clave => $valor) {
    echo "$clave:$valor ";                // 0:Perro 1:Gato 2:Oso 3:León
}
echo "\n";
// #endregion
