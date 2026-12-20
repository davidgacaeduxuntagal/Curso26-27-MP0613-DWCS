<?php
/*
 * ej6_3_predefinidas.php — Interfaces predefinidas: Countable, Stringable, JsonSerializable
 * ENLACE: https://www.php.net/manual/es/reserved.interfaces.php
 */
// #region cesta
final class Cesta implements Countable, JsonSerializable, Stringable
{
    private array $lineas = [];           // código del producto => unidades

    public function anadir(string $codigo, int $unidades = 1): void
    {
        $this->lineas[$codigo] = ($this->lineas[$codigo] ?? 0) + $unidades;
    }

    public function count(): int          // Countable: count($cesta)
    {
        return array_sum($this->lineas);
    }

    public function jsonSerialize(): mixed  // JsonSerializable: lo que escribe json_encode($cesta)
    {
        return ['lineas' => $this->lineas, 'unidades' => $this->count()];
    }

    public function __toString(): string  // Stringable: echo $cesta
    {
        return "Cesta con " . count($this) . " unidades";
    }
}
$cesta = new Cesta();
$cesta->anadir('GALAXYA6');
$cesta->anadir('CABLEHDMI', 3);
echo count($cesta), "\n";                 // 4
echo $cesta, "\n";                        // Cesta con 4 unidades
echo json_encode($cesta), "\n";           // {"lineas":{"GALAXYA6":1,"CABLEHDMI":3},"unidades":4}
// #endregion
