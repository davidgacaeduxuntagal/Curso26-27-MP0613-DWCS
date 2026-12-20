<?php
/*
 * ej15_reflection.php — La Reflection API: examinar y manejar clases y objetos mientras se ejecuta el programa
 * ENLACE: https://www.php.net/manual/es/book.reflection.php
 */
// #region clases
class Autor
{
    public string $articuloID = '';

    public function __construct(private string $nombre)
    {
    }

    public function nuevoArticulo(string $articuloID): void
    {
        $this->articuloID = $articuloID;
    }

    public function publicar(): bool
    {
        echo "Publicado el artículo {$this->articuloID}\n";
        return true;
    }

    public function obtenerNombre(): string
    {
        return $this->nombre;
    }
}

class Post
{
    // Post no conoce la clase Autor: recibe "algo" que tenga nuevoArticulo() y publicar()
    public function publicarNuevoArticulo(object $autor): void
    {
        $autor->nuevoArticulo('2451');
        $autor->publicar();
    }
}

class Manager
{
    public function hacerTarea(DateTime $fecha): void
    {
        if ((new DateTime())->getTimestamp() > $fecha->getTimestamp()) {   // si la fecha ya ha pasado
            $autor = new Autor('Diego');
            $post = new Post();
            $post->publicarNuevoArticulo($autor);
        }
    }
}
(new Manager())->hacerTarea(new DateTime('2026-01-01'));   // Publicado el artículo 2451
// #endregion

// #region informacion
$autor = new Autor('Diego');
$reflector = new ReflectionClass($autor);           // también new ReflectionClass('Autor') o Autor::class
echo $reflector->getName(), "\n";                   // Autor
foreach ($reflector->getMethods() as $metodo) {
    echo $metodo->getName(), " ";                   // __construct nuevoArticulo publicar obtenerNombre
}
echo "\n";
foreach ($reflector->getProperties() as $propiedad) {   // todas, también las privadas
    $visibilidad = $propiedad->isPrivate() ? 'private' : 'public';
    echo "$visibilidad {$propiedad->getType()} \${$propiedad->getName()}\n";
}
// public string $articuloID
// private string $nombre
$constructor = $reflector->getConstructor();
foreach ($constructor->getParameters() as $parametro) {
    echo $parametro->getName(), ": ", $parametro->getType(), $parametro->isPromoted() ? " (promocionado)" : "", "\n";
}
// nombre: string (promocionado)
// #endregion

// #region invoke
$autor->nuevoArticulo('2452');
$metodoPublicar = $reflector->getMethod('publicar');   // un ReflectionMethod
$metodoPublicar->invoke($autor);          // = $autor->publicar(): Publicado el artículo 2452
// #endregion

// #region privada
$nombreAutor = $reflector->getProperty('nombre');      // un ReflectionProperty de una propiedad privada
echo $nombreAutor->getValue($autor), "\n";             // Diego (desde PHP 8.1 sin setAccessible(true))
$nombreAutor->setValue($autor, 'Helena');              // ¡se salta la encapsulación!
echo $autor->obtenerNombre(), "\n";                    // Helena
// #endregion

// #region crear
$otro = $reflector->newInstanceArgs(['nombre' => 'Uxía']);   // crear un objeto con argumentos (con nombre)
echo $otro->obtenerNombre(), "\n";        // Uxía
var_dump($reflector->isFinal(), $reflector->hasMethod('publicar'), $reflector->implementsInterface('Countable'));
// bool(false) bool(true) bool(false)
// #endregion

// #region indirecta
// "Reflexión indirecta": llamar a un método cuyo nombre está en una variable
var_dump(call_user_func([$autor, 'obtenerNombre']));   // string(6) "Helena"
$nombreMetodo = 'obtenerNombre';
var_dump($autor->$nombreMetodo());                     // string(6) "Helena"
$clase = 'Autor';
$nuevo = new $clase('Breixo');                         // también con el nombre de la clase
// ¡Nunca con un nombre que llegue del usuario sin comprobarlo contra una lista de valores permitidos!
$permitidos = ['obtenerNombre', 'publicar'];
$pedido = 'obtenerNombre';                             // imagina que viene de $_GET
if (in_array($pedido, $permitidos, true)) {
    echo $nuevo->$pedido(), "\n";                      // Breixo
}
// #endregion
