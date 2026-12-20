<?php
/*
 * ej4_serializar.php — Serializar objetos: serialize, unserialize, __serialize, __unserialize, __sleep y __wakeup
 * ENLACE: https://www.php.net/manual/es/function.serialize.php
 * ENLACE: https://www.php.net/manual/es/language.oop5.magic.php#object.serialize
 */
// #region basico
class Producto
{
    public static int $creados = 0;       // lo estático pertenece a la clase: no se serializa
    private float $coste = 120.0;         // lo privado sí se serializa

    public function __construct(public string $codigo = '', public string $nombre = '', public float $pvp = 0.0)
    {
        self::$creados++;
    }
}
$p = new Producto('GALAXYA6', 'Samsung Galaxy A6', 239.99);
$a = serialize($p);
echo $a, "\n";
// O:8:"Producto":4:{s:15:"\0Producto\0coste";d:120;s:6:"codigo";s:8:"GALAXYA6";s:6:"nombre";s:17:"Samsung Galaxy A6";s:3:"pvp";d:239.99;}
$copia = unserialize($a);                 // reconstruye el objeto (la clase tiene que estar definida)
echo $copia->nombre, " ", get_class($copia), "\n";   // Samsung Galaxy A6 Producto
var_dump($copia == $p, $copia === $p);    // bool(true) bool(false): un objeto nuevo igual al original
echo Producto::$creados, "\n";            // 1: unserialize no llama al constructor
// #endregion

// #region magicos
// __serialize decide qué se guarda; __unserialize reconstruye el objeto (por ejemplo, reabre recursos)
class Tweet
{
    private $registro;                    // un recurso (fichero abierto): no se puede serializar

    public function __construct(private int $id, private string $texto)
    {
        $this->abrirRegistro();
    }

    private function abrirRegistro(): void
    {
        $this->registro = fopen('php://memory', 'w');
    }

    public function __serialize(): array
    {
        return ['id' => $this->id, 'texto' => $this->texto];   // sin el recurso
    }

    public function __unserialize(array $datos): void
    {
        $this->id = $datos['id'];
        $this->texto = $datos['texto'];
        $this->abrirRegistro();           // lo que no se guardó, se vuelve a crear
    }

    public function registroAbierto(): bool
    {
        return is_resource($this->registro);
    }
}
$t = unserialize(serialize(new Tweet(12, 'Hola, ¿qué tal?')));
var_dump($t->registroAbierto());          // bool(true)
// #endregion

// #region sleep
// La forma antigua (sigue funcionando): __sleep devuelve los nombres de las propiedades a guardar y
// __wakeup se ejecuta al deserializar
class TweetAntiguo
{
    public $conexion = null;

    public function __construct(public int $id = 0, public string $texto = '')
    {
    }

    public function __sleep(): array
    {
        return ['id', 'texto'];
    }

    public function __wakeup(): void
    {
        $this->conexion = 'conexión restablecida';
    }
}
$t = unserialize(serialize(new TweetAntiguo(13, 'Adiós')));
echo $t->texto, ": ", $t->conexion, "\n"; // Adiós: conexión restablecida
// #endregion

// #region allowed
$foo = serialize([new Producto('X1', 'Uno'), new TweetAntiguo(1, 'dos')]);
// Convertir todos los objetos en objetos __PHP_Incomplete_Class
$data = unserialize($foo, ["allowed_classes" => false]);
echo get_class($data[0]), "\n";           // __PHP_Incomplete_Class
// Convertir todos los objetos en __PHP_Incomplete_Class excepto los de las clases indicadas
$data = unserialize($foo, ["allowed_classes" => ["Producto"]]);
echo get_class($data[0]), " ", get_class($data[1]), "\n";   // Producto __PHP_Incomplete_Class
// Comportamiento predeterminado (lo mismo que omitir el segundo argumento): acepta todas las clases
$data = unserialize($foo, ["allowed_classes" => true]);
echo get_class($data[1]), "\n";           // TweetAntiguo
// #endregion

// #region json
// Para intercambiar datos con otras aplicaciones (o guardar datos que no son de PHP), mejor JSON
class Libro implements JsonSerializable
{
    public function __construct(private string $isbn, private string $titulo)
    {
    }

    public function jsonSerialize(): array
    {
        return ['isbn' => $this->isbn, 'titulo' => $this->titulo];
    }
}
echo json_encode(new Libro('978-84-206-0904-2', 'Memorias dun neno labrego'), JSON_UNESCAPED_UNICODE), "\n";
// {"isbn":"978-84-206-0904-2","titulo":"Memorias dun neno labrego"}
// #endregion
