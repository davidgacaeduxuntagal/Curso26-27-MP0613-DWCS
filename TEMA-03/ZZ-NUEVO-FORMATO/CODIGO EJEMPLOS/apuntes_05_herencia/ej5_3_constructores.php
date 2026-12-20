<?php
/*
 * ej5_3_constructores.php — Constructores y herencia: parent::__construct
 * ENLACE: https://www.php.net/manual/es/language.oop5.decon.php
 */
// #region producto
class Producto
{
    public string $codigo;
    public string $nombre;
    public string $nombreCorto;
    public float $pvp;

    public function __construct(array $row)  // recibe un array con los datos, como una fila de la BD
    {
        $this->codigo = $row['cod'];
        $this->nombre = $row['nombre'];
        $this->nombreCorto = $row['nombre_corto'];
        $this->pvp = $row['pvp'];
    }

    public function muestra(): void
    {
        echo "<p>" . $this->codigo . "</p>\n";
    }
}
// #endregion

// #region sinconstructor
class Ordenador extends Producto          // sin constructor propio: se usa automáticamente el del padre
{
}
$o = new Ordenador(['cod' => 'ACERAX3', 'nombre' => 'Acer AX3950', 'nombre_corto' => 'Acer AX3950', 'pvp' => 410]);
echo $o->nombre, "\n";                    // Acer AX3950
// #endregion

// #region tv
class TV extends Producto
{
    public int $pulgadas;
    public string $tecnologia;

    public function __construct(array $row)
    {
        parent::__construct($row);        // con constructor propio hay que llamar al del padre a mano
        $this->pulgadas = $row['pulgadas'];
        $this->tecnologia = $row['tecnologia'];
    }

    public function muestra(): void
    {
        echo "<p>" . $this->pulgadas . " pulgadas</p>\n";
    }
}
$t = new TV(['cod' => 'LGOLED55', 'nombre' => 'LG OLED 55"', 'nombre_corto' => 'LG OLED', 'pvp' => 1299,
             'pulgadas' => 55, 'tecnologia' => 'OLED']);
echo "{$t->nombre} ({$t->tecnologia})\n"; // LG OLED 55" (OLED)
$t->muestra();                            // <p>55 pulgadas</p>
// #endregion

// #region entidad
// Lo mismo con promoción de propiedades
class Entidad
{
    public function __construct(protected array $meta)
    {
    }
}
class Tweet extends Entidad
{
    public function __construct(protected int $id, protected string $texto, array $meta)
    {
        parent::__construct($meta);
    }

    public function resumen(): string
    {
        return "#{$this->id}: {$this->texto} (" . count($this->meta) . " datos)";
    }
}
echo (new Tweet(54, "Hola, ¿qué tal?", ['retweets' => 23, 'favoritos' => 17]))->resumen(), "\n";
// #54: Hola, ¿qué tal? (2 datos)
// #endregion
