<?php
/*
 * ej9_magicos.php — Métodos mágicos: __get, __set, __isset, __unset, __toString, __call, __callStatic,
 *                   __invoke y __debugInfo
 * ENLACE: https://www.php.net/manual/es/language.oop5.magic.php
 * ENLACE: https://www.php.net/manual/es/language.oop5.overloading.php
 */
// #region tweet
class Tweet
{
    public function __construct(protected int $id, protected string $texto)
    {
    }

    public function __get(string $propiedad): mixed      // al leer una propiedad inaccesible o inexistente
    {
        if (property_exists($this, $propiedad)) {
            return $this->$propiedad;
        }
        throw new OutOfRangeException("No existe la propiedad $propiedad");
    }

    public function __set(string $propiedad, mixed $valor): void   // al escribirla
    {
        if ($propiedad === 'texto') {    // solo dejamos cambiar el texto, y comprobado
            $this->texto = mb_substr(trim($valor), 0, 280);
        } else {
            throw new OutOfRangeException("No se puede cambiar $propiedad");
        }
    }

    public function __isset(string $propiedad): bool     // isset() y empty() sobre esas propiedades
    {
        return isset($this->$propiedad);
    }

    public function __unset(string $propiedad): void     // unset()
    {
        throw new LogicException("No se puede borrar $propiedad");
    }

    public function __toString(): string                 // el objeto usado como texto
    {
        return $this->texto;
    }
}
$tweet = new Tweet(54, "Hola, ¿qué tal?");
echo $tweet->texto, "\n";                 // Hola, ¿qué tal?        (__get)
$tweet->texto = "  Estableciendo un tweet  ";             //          (__set)
echo $tweet, "\n";                        // Estableciendo un tweet (__toString)
var_dump(isset($tweet->id), isset($tweet->autor));        // bool(true) bool(false) (__isset)
try {
    $tweet->id = 99;
} catch (OutOfRangeException $e) {
    echo $e->getMessage(), "\n";          // No se puede cambiar id
}
// #endregion

// #region datos
// Propiedades "virtuales" guardadas en un array
class Datos
{
    protected array $datos = [];

    public function __set(string $nombre, mixed $valor): void
    {
        $this->datos[$nombre] = $valor;
    }

    public function __get(string $nombre): mixed
    {
        return $this->datos[$nombre] ?? null;
    }
}
$datos = new Datos();
$datos->primero = "Este es el primer dato";
$datos->segundo = "Este es el segundo dato";
echo $datos->primero, " / ", $datos->segundo, "\n";
var_dump($datos->noexisto);               // NULL (sin aviso: lo decide __get)
// #endregion

// #region call
class TweetConMeta
{
    public function __construct(protected int $id, protected string $texto, protected array $meta)
    {
    }

    protected function retweet(): void
    {
        $this->meta['retweets']++;
    }

    protected function favorito(): void
    {
        $this->meta['favoritos']++;
    }

    public function meta(): array
    {
        return $this->meta;
    }

    public function __call(string $metodo, array $parametros): mixed   // método inaccesible o inexistente
    {
        if (in_array($metodo, ['retweet', 'favorito'], true)) {
            return $this->$metodo(...$parametros);
        }
        throw new BadMethodCallException("No existe el método $metodo");
    }
}
$tweet = new TweetConMeta(43, 'Hola, ¿qué tal?', ['retweets' => 23, 'favoritos' => 17]);
$tweet->retweet();
print_r($tweet->meta());                  // [retweets => 24, favoritos => 17]
// #endregion

// #region delegar
// __call para delegar en un objeto inyectado
class Ubicacion
{
    public function __construct(protected float $latitud, protected float $longitud)
    {
    }

    public function getUbicacion(): array
    {
        return ['latitud' => $this->latitud, 'longitud' => $this->longitud];
    }
}
class TweetConUbicacion
{
    public function __construct(protected int $id, protected string $texto, protected Ubicacion $ubicacion)
    {
    }

    public function __call(string $metodo, array $parametros): mixed
    {
        if (method_exists($this->ubicacion, $metodo)) {
            return $this->ubicacion->$metodo(...$parametros);
        }
        throw new BadMethodCallException("No existe el método $metodo");
    }
}
$tweet = new TweetConUbicacion(34, 'Hola, ¿qué tal?', new Ubicacion(42.2406, -8.7207));
print_r($tweet->getUbicacion());          // [latitud => 42.2406, longitud => -8.7207]
// #endregion

// #region callstatic
class Formato
{
    public static function __callStatic(string $metodo, array $parametros): string
    {
        return match ($metodo) {          // Formato::euros(1234.5), Formato::mayusculas("hola")...
            'euros' => number_format($parametros[0], 2, ',', '.') . ' €',
            'mayusculas' => mb_strtoupper($parametros[0]),
            default => throw new BadMethodCallException("Formato::$metodo no existe"),
        };
    }
}
echo Formato::euros(1234.5), " ", Formato::mayusculas('ñandú'), "\n";   // 1.234,50 € ÑANDÚ
// #endregion

// #region invoke
class Usuario
{
    private array $timeline = [];

    public function __construct(public string $nombre)
    {
    }

    public function anadirTweet(TweetSimple $tweet): void
    {
        $this->timeline[] = $tweet;
    }

    public function cuantos(): int
    {
        return count($this->timeline);
    }
}
class TweetSimple
{
    public function __construct(protected int $id, protected string $texto)
    {
    }

    public function __invoke(Usuario $usuario): Usuario  // el objeto se puede usar como una función
    {
        $usuario->anadirTweet($this);
        return $usuario;
    }
}
$usuarios = [new Usuario('Pepa'), new Usuario('Pepe'), new Usuario('John')];
$tweet = new TweetSimple(53, 'Hola, ¿qué tal?');
$usuarios = array_map($tweet, $usuarios); // aplica __invoke a cada usuario
echo $usuarios[2]->cuantos(), "\n";       // 1
$tweet($usuarios[0]);                     // llamada directa
echo $usuarios[0]->cuantos(), "\n";       // 2
var_dump(is_callable($tweet));            // bool(true)

class Descuento
{
    public function __construct(private float $porcentaje)
    {
    }

    public function __invoke(float $precio): float
    {
        return round($precio * (1 - $this->porcentaje / 100), 2);
    }
}
$blackFriday = new Descuento(20);
echo implode(', ', array_map($blackFriday, [10, 19.99, 100])), "\n";   // 8, 15.99, 80
// #endregion

// #region debuginfo
class Credenciales
{
    public function __construct(private string $usuario, private string $clave)
    {
    }

    public function __debugInfo(): array  // lo que muestra var_dump
    {
        return ['usuario' => $this->usuario, 'clave' => '******'];
    }
}
var_dump(new Credenciales('gestor', 'secreto'));
// object(Credenciales)#5 (2) { ["usuario"]=> string(6) "gestor" ["clave"]=> string(6) "******" }
// #endregion
