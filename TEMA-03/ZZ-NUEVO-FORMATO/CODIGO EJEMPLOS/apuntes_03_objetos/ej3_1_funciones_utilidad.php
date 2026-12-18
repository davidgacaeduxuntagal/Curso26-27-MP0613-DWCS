<?php
/*
 * ej3_1_funciones_utilidad.php — instanceof y funciones de utilidad para clases y objetos
 * ENLACE: https://www.php.net/manual/es/ref.classobj.php
 */
class Producto
{
    private string $codigo = '';
    protected float $coste = 0.0;
    public string $nombre = '';
    public float $pvp = 0.0;

    public function muestra(): void
    {
        echo "<p>{$this->codigo}</p>\n";
    }

    public function vende(int $unidades): void
    {
    }

    private function calcularMargen(): float
    {
        return $this->pvp - $this->coste;
    }

    public function propiedadesVisibles(): array
    {
        return get_object_vars($this);    // desde dentro de la clase se ven todas
    }
}

// #region instanceof
$p = new Producto();
if ($p instanceof Producto) {
    echo "\$p es un Producto\n";          // $p es un Producto
}
// #endregion

// #region utilidad
echo "La clase es: " . get_class($p), "\n";                  // La clase es: Producto
if (class_exists('Producto')) {
    $otro = new Producto();
}
echo count(get_declared_classes()) > 100 ? "Hay más de 100 clases declaradas\n" : "";   // las de PHP + las nuestras
class_alias('Producto', 'Articulo');
$a = new Articulo();
echo get_class($a), "\n";                                    // Producto (Articulo es solo otro nombre)
print_r(get_class_methods('Producto'));                       // [muestra, vende, propiedadesVisibles] (las accesibles desde aquí)
var_dump(method_exists('Producto', 'calcularMargen'));        // bool(true): aunque sea privado
print_r(get_class_vars('Producto'));                          // [nombre => '', pvp => 0] (accesibles desde aquí)
print_r(array_keys(get_object_vars($p)));                     // [nombre, pvp]
print_r(array_keys($p->propiedadesVisibles()));               // [codigo, coste, nombre, pvp]
var_dump(property_exists('Producto', 'codigo'));              // bool(true): aunque sea privada
// #endregion

// #region tipos
class Tienda
{
    // El parámetro debe ser un objeto de la clase Producto (o de una hija) y devuelve un float
    public function precioProducto(Producto $p): float
    {
        $precio = round($p->pvp * 1.21, 2);
        return $precio;
    }
}
$p->pvp = 100;
$tienda = new Tienda();
echo $tienda->precioProducto($p), "\n";   // 121
try {
    $tienda->precioProducto("Teclado");   // no es un Producto: TypeError, que se puede capturar
} catch (TypeError $e) {
    echo "TypeError: ", strstr($e->getMessage(), ',', true), "\n";
    // TypeError: Tienda::precioProducto(): Argument #1 ($p) must be of type Producto
}
// #endregion

// #region aguacate
class Aguacate
{
    public int $calorias = 100;
}
class Comensal
{
    public int $energia = 0;
    public int $energiaMedia = 0;

    public function comerAguacate(Aguacate $aguacate): void
    {
        $this->energia += $aguacate->calorias;
    }

    public function mostrarEnergia(): string
    {
        return "Energía actual: " . $this->energia;
    }

    public function calcularEnergia(array $comidas): int
    {
        return count($comidas) * $this->energiaMedia;
    }
}
$sonia = new Comensal();
$almuerzo = new Aguacate();
$sonia->comerAguacate($almuerzo);
$sonia->comerAguacate($almuerzo);
echo $sonia->mostrarEnergia(), "\n";      // Energía actual: 200
$sonia->energiaMedia = 480;
echo $sonia->calcularEnergia(["Desayuno", "Almuerzo", "Comida", "Cena"]), "\n";   // 1920
try {
    $sonia->comerAguacate("Kiwi");
} catch (TypeError $e) {
    echo strstr($e->getMessage(), ',', true), "\n";
    // Comensal::comerAguacate(): Argument #1 ($aguacate) must be of type Aguacate
}
try {
    echo $sonia->calcularEnergia(4);
} catch (TypeError $e) {
    echo strstr($e->getMessage(), ',', true), "\n";
    // Comensal::calcularEnergia(): Argument #1 ($comidas) must be of type array
}
// #endregion
