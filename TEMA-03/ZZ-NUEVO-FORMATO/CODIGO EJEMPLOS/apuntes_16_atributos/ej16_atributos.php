<?php
/*
 * ej16_atributos.php — Atributos (PHP 8.0) y su lectura con Reflection: un validador y un enrutador
 * ENLACE: https://www.php.net/manual/es/language.attributes.php
 * ENLACE: https://www.php.net/manual/es/reflectionclass.getattributes.php
 */
declare(strict_types=1);

// #region reglas
interface Regla
{
    public function comprobar(mixed $valor): ?string;    // mensaje de error o null
}

#[Attribute(Attribute::TARGET_PROPERTY)]
final class Requerido implements Regla
{
    public function comprobar(mixed $valor): ?string
    {
        return trim((string) $valor) === '' ? 'es obligatorio' : null;
    }
}

#[Attribute(Attribute::TARGET_PROPERTY)]
final class Longitud implements Regla
{
    public function __construct(public int $min = 0, public int $max = PHP_INT_MAX)
    {
    }

    public function comprobar(mixed $valor): ?string
    {
        $n = mb_strlen((string) $valor);
        return ($n < $this->min || $n > $this->max) ? "debe tener entre $this->min y $this->max caracteres" : null;
    }
}

#[Attribute(Attribute::TARGET_PROPERTY)]
final class Email implements Regla
{
    public function comprobar(mixed $valor): ?string
    {
        return filter_var($valor, FILTER_VALIDATE_EMAIL) === false ? 'no es un correo válido' : null;
    }
}
// #endregion

// #region alta
final class AltaCliente                                   // las reglas, junto a cada propiedad
{
    public function __construct(
        #[Requerido, Longitud(min: 2, max: 40)] public string $nombre = '',
        #[Requerido, Email] public string $email = '',
    ) {
    }
}
// #endregion

// #region validar
function validar(object $objeto): array                   // sirve para CUALQUIER clase
{
    $errores = [];
    foreach ((new ReflectionObject($objeto))->getProperties() as $propiedad) {
        foreach ($propiedad->getAttributes(Regla::class, ReflectionAttribute::IS_INSTANCEOF) as $atributo) {
            $mensaje = $atributo->newInstance()->comprobar($propiedad->getValue($objeto));
            if ($mensaje !== null) {
                $errores[$propiedad->getName()][] = $mensaje;
            }
        }
    }
    return $errores;
}
print_r(validar(new AltaCliente('A', 'ana@')));
// [nombre => [debe tener entre 2 y 40 caracteres], email => [no es un correo válido]]
print_r(validar(new AltaCliente('Ana Pérez', 'ana@example.com')));   // [] (sin errores)
// #endregion

// #region info
$atributos = (new ReflectionProperty(AltaCliente::class, 'nombre'))->getAttributes();
foreach ($atributos as $atributo) {
    echo $atributo->getName(), " ", json_encode($atributo->getArguments()), "\n";
}
// Requerido []
// Longitud {"min":2,"max":40}
// #endregion

// #region ruta
#[Attribute(Attribute::TARGET_METHOD | Attribute::IS_REPEATABLE)]
final class Ruta
{
    public function __construct(public string $metodo, public string $patron)
    {
    }
}

final class ProductoController
{
    #[Ruta('GET', '/productos')]
    public function listar(): string
    {
        return 'Listado de productos';
    }

    #[Ruta('GET', '/productos/{id}')]
    #[Ruta('GET', '/articulos/{id}')]                     // repetible: dos rutas para el mismo método
    public function ver(string $id): string
    {
        return "Ficha del producto $id";
    }
}

function despachar(string $metodo, string $url, object $controlador): string
{
    foreach ((new ReflectionObject($controlador))->getMethods() as $accion) {
        foreach ($accion->getAttributes(Ruta::class) as $atributo) {
            $ruta = $atributo->newInstance();
            $regex = '#^' . preg_replace('#\{(\w+)\}#', '(?P<$1>[^/]+)', $ruta->patron) . '$#';
            if ($ruta->metodo === $metodo && preg_match($regex, $url, $m)) {
                $argumentos = array_filter($m, 'is_string', ARRAY_FILTER_USE_KEY);
                return $accion->invokeArgs($controlador, $argumentos);
            }
        }
    }
    return '404 No encontrado';
}
$controlador = new ProductoController();
echo despachar('GET', '/productos', $controlador), "\n";        // Listado de productos
echo despachar('GET', '/articulos/PIXEL9', $controlador), "\n"; // Ficha del producto PIXEL9
echo despachar('POST', '/productos', $controlador), "\n";       // 404 No encontrado
// #endregion

// #region predefinidos
class Usuario
{
    public function iniciarSesion(string $usuario, #[SensitiveParameter] string $clave): void
    {
        throw new RuntimeException('Usuario o contraseña incorrectos');
    }
}
try {
    (new Usuario())->iniciarSesion('gestor', 'secreto');
} catch (RuntimeException $e) {
    // En la traza, el valor de $clave aparece oculto: Object(SensitiveParameterValue)
    echo str_contains($e->getTraceAsString(), 'secreto') ? "Se ve la clave\n" : "La clave no aparece en la traza\n";
}
// #endregion
