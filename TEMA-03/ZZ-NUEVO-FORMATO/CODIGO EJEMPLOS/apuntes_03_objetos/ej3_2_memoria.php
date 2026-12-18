<?php
/*
 * ej3_2_memoria.php — Los objetos en memoria: asignación, referencias, paso a funciones, clone y __clone
 * ENLACE: https://www.php.net/manual/es/language.oop5.references.php
 * ENLACE: https://www.php.net/manual/es/language.oop5.cloning.php
 */
class Producto
{
    public string $codigo = '';
    public string $nombre = '';
}

// #region asignar
$p = new Producto();
$p->nombre = 'Samsung Galaxy S';
$a = $p;                                  // NO copia el objeto: $a y $p son dos identificadores del MISMO objeto
$a->nombre = 'Samsung Galaxy A6';
echo $p->nombre, "\n";                    // Samsung Galaxy A6
// #endregion

// #region referencias
// Con las variables de otros tipos, = copia. Con & se crea una referencia: otro nombre para la misma variable
$x = 'Samsung Galaxy A6';
$y = &$x;
$y = 'Pixel 9';
echo $x, "\n";                            // Pixel 9

function suma(int &$v): void              // parámetro por referencia
{
    $v++;
}
$n = 3;
suma($n);
echo $n, "\n";                            // 4
// #endregion

// #region asignadareferencia
class ClaseA
{
    public string $var = '';
}
$objeto = new ClaseA();
$asignada = $objeto;                      // otro identificador del mismo objeto
$referencia = &$objeto;                   // otro nombre para la MISMA VARIABLE $objeto
$objeto->var = 'La propiedad $var de $asignada tendrá este valor';
$objeto = null;                           // también afecta a $referencia, pero no a $asignada
var_dump($objeto, $referencia);           // NULL NULL
echo $asignada->var, "\n";                // La propiedad $var de $asignada tendrá este valor
// #endregion

// #region funcion
class Perro
{
    public string $nombre = '';
}
function cambiarNombre(Perro $perro, string $nombre): void
{
    $perro->nombre = $nombre;             // la función recibe el MISMO objeto: no hace falta &
}
$unPerro = new Perro();
$unPerro->nombre = "Werthers";
cambiarNombre($unPerro, "Smirnoff");
echo $unPerro->nombre, "\n";              // Smirnoff
$otroPerro = clone $unPerro;              // clone: una copia independiente
cambiarNombre($otroPerro, "Donald");
echo $unPerro->nombre, " y ", $otroPerro->nombre, "\n";   // Smirnoff y Donald
// #endregion

// #region stdclass
$perro1 = new stdClass();
$perro2 = $perro1;                        // el mismo objeto
$perro1->nombre = "Werthers";
$perro2->nombre = "John";
echo $perro1->nombre, " ", $perro2->nombre, "\n";   // John John
$perro1 = new stdClass();
$perro2 = clone $perro1;                  // dos objetos distintos
$perro1->nombre = "Werthers";
$perro2->nombre = "John";
echo $perro1->nombre, " ", $perro2->nombre, "\n";   // Werthers John
// #endregion

// #region clonecodigo
class ProductoTienda
{
    private static int $ultimo = 0;
    public string $codigo;

    public function __construct(public string $nombre)
    {
        $this->codigo = self::nuevoCodigo();
    }

    private static function nuevoCodigo(): string
    {
        return sprintf('P%04d', ++self::$ultimo);
    }

    public function __clone(): void       // sin parámetros; se ejecuta SOBRE LA COPIA, después de copiar
    {
        $this->codigo = self::nuevoCodigo();
    }
}
$p = new ProductoTienda('Samsung Galaxy A6');
$a = clone $p;
echo "$p->codigo $a->codigo $a->nombre\n";   // P0001 P0002 Samsung Galaxy A6
// #endregion

// #region profunda
class Notificacion
{
    private bool $leida = false;

    public function marcarLeida(): void
    {
        $this->leida = true;
    }

    public function estaLeida(): bool
    {
        return $this->leida;
    }
}
class Tweet
{
    public function __construct(public int $id, public string $texto, public Notificacion $notificacion)
    {
    }

    public function __clone(): void
    {
        // clone copia la propiedad, pero la copia y el original COMPARTEN el objeto Notificacion:
        // lo clonamos también (copia profunda)
        $this->notificacion = clone $this->notificacion;
    }
}
$tweet1 = new Tweet(123, 'Hola, ¿qué tal?', new Notificacion());
$tweet2 = clone $tweet1;
$tweet1->notificacion->marcarLeida();
var_dump($tweet1->notificacion->estaLeida(), $tweet2->notificacion->estaLeida());   // bool(true) bool(false)
// Sin el método __clone, las dos darían true
// #endregion
