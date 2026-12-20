<?php
/*
 * ej14_2_iteradores_estructuras.php — Iteradores y estructuras de datos de la SPL
 * ENLACE: https://www.php.net/manual/es/spl.iterators.php
 * ENLACE: https://www.php.net/manual/es/spl.datastructures.php
 */
// #region append
$domesticos = new ArrayObject(["perro", "gato", "conejo"]);
$salvajes = new ArrayObject(["oso", "tiburón", "tigre"]);
$iterador = new AppendIterator();         // recorrer varios iteradores seguidos
$iterador->append($domesticos->getIterator());
$iterador->append($salvajes->getIterator());
foreach ($iterador as $animal) {
    echo $animal, " ";                    // perro gato conejo oso tiburón tigre
}
echo "\n";
// #endregion

// #region colecciones
abstract class Elemento
{
    public function __construct(public string $titulo)
    {
    }
}
class Enlace extends Elemento
{
}
class Articulo extends Elemento
{
}
abstract class ColeccionElementos implements IteratorAggregate
{
    private ArrayObject $elementos;

    public function __construct()
    {
        $this->elementos = new ArrayObject();
    }

    public function anadir(Elemento $elemento): void
    {
        $this->elementos->append($elemento);
    }

    public function getIterator(): Iterator
    {
        return $this->elementos->getIterator();
    }
}
class ColeccionArticulos extends ColeccionElementos
{
    public function __construct()
    {
        parent::__construct();
        $this->anadir(new Articulo("Primer artículo"));
        $this->anadir(new Articulo("Segundo artículo"));
    }
}
class ColeccionEnlaces extends ColeccionElementos
{
    public function __construct()
    {
        parent::__construct();
        $this->anadir(new Enlace("Primer enlace"));
        $this->anadir(new Enlace("Segundo enlace"));
    }
}
$it = new AppendIterator();
$it->append((new ColeccionArticulos())->getIterator());
$it->append((new ColeccionEnlaces())->getIterator());
foreach ($it as $elemento) {
    echo $elemento->titulo, " | ";        // Primer artículo | Segundo artículo | Primer enlace | Segundo enlace |
}
echo "\n";
// #endregion

// #region filter
class EmpiezaPorC extends FilterIterator  // clase abstracta: hay que escribir accept()
{
    public function accept(): bool        // ¿se acepta el elemento actual?
    {
        return str_starts_with($this->getInnerIterator()->current(), 'c');
    }
}
$animales = ["perro", "conejo", "pantera", "cerdo", "gato", "caballo"];
foreach (new EmpiezaPorC(new ArrayIterator($animales)) as $clave => $valor) {
    echo "$clave:$valor ";                // 1:conejo 3:cerdo 5:caballo
}
echo "\n";
// Lo mismo, sin crear una clase, con CallbackFilterIterator y una función flecha
$filtro = new CallbackFilterIterator(new ArrayIterator($animales), fn($v) => str_starts_with($v, 'c'));
echo implode(', ', iterator_to_array($filtro, false)), "\n";   // conejo, cerdo, caballo
// #endregion

// #region limit
// LimitIterator(iterador, desde, cuántos): solo una parte (paginar)
foreach (new LimitIterator(new ArrayIterator($animales), 2, 3) as $clave => $valor) {
    echo "$clave:$valor ";                // 2:pantera 3:cerdo 4:gato
}
echo "\n";
$porPagina = 2;
for ($pagina = 0; $pagina < 3; $pagina++) {
    $trozo = new LimitIterator(new ArrayIterator($animales), $pagina * $porPagina, $porPagina);
    echo "Página ", $pagina + 1, ": ", implode(', ', iterator_to_array($trozo, false)), "\n";
}
// Página 1: perro, conejo
// Página 2: pantera, cerdo
// Página 3: gato, caballo
// #endregion

// #region norewind
$iterador = new NoRewindIterator(new ArrayIterator(["perro", "conejo", "pantera"]));
for ($i = 1; $i <= 3; $i++) {
    foreach ($iterador as $animal) {      // no se rebobina: solo la primera vuelta muestra algo
        echo $animal, " ";
    }
}
echo "\n";                                // perro conejo pantera
// #endregion

// #region estructuras
$pila = new SplStack();                   // último en entrar, primero en salir
$pila->push('página 1');
$pila->push('página 2');
$pila->push('página 3');
echo $pila->pop(), " / ", $pila->top(), "\n";   // página 3 / página 2

$cola = new SplQueue();                   // primero en entrar, primero en salir
$cola->enqueue('pedido 1');
$cola->enqueue('pedido 2');
echo $cola->dequeue(), " (quedan ", count($cola), ")\n";   // pedido 1 (quedan 1)

$asistentes = new SplObjectStorage();     // conjunto de objetos sin repetidos, con un dato asociado
$ana = new stdClass();
$luis = new stdClass();
$asistentes[$ana] = 'mesa 1';
$asistentes[$luis] = 'mesa 2';
$asistentes[$ana] = 'mesa 3';             // el mismo objeto: se sustituye el dato
echo count($asistentes), " ", $asistentes[$ana], "\n";   // 2 mesa 3

$lista = new ArrayObject(['b' => 2, 'a' => 1]);   // un array con forma de objeto
$lista->ksort();
echo implode(',', array_keys($lista->getArrayCopy())), " ", count($lista), "\n";   // a,b 2
// #endregion
