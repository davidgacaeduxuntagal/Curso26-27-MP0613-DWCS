<?php
// Producto.php: un fichero para cada clase, con el mismo nombre que la clase (y sin etiqueta de cierre)

class Producto
{
    private string $codigo = '';
    public string $nombre = '';
    public float $pvp = 0.0;

    public function muestra(): void
    {
        echo "<p>" . $this->codigo . "</p>\n";
    }
}
