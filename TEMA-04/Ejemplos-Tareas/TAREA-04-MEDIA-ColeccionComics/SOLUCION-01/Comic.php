<?php
declare(strict_types=1);
/*
 * Comic.php — Un cómic de la colección
 *  Las propiedades se llaman igual que las columnas de la consulta: así PDO::FETCH_CLASS crea directamente un
 *  objeto Comic con los datos de cada fila (ver ComicRepositorio::comoComics()).
 */
// class Comic: una propiedad pública con tipo por cada columna (más nombreEditorial, del JOIN) y constructor con valores por defecto
class Comic
{
    // Promoción de propiedades en el constructor (PHP 8): cada parámetro es también una propiedad pública.
    // Todos tienen valor por defecto: se puede hacer new Comic() y también new Comic(titulo: 'Akira', numero: 2).
    public function __construct(
        public ?int $id = null,                // null mientras no se ha guardado en la base de datos
        public string $titulo = '',
        public int $numero = 1,
        public int $editorial = 0,             // id de la editorial (clave ajena)
        public int $anio = 0,
        public float $precio = 0.0,            // DECIMAL llega de PDO como texto ("16.00") y se convierte a float
        public bool $leido = false,            // TINYINT(1): 0 o 1 se convierten en false o true
        public string $nombreEditorial = '',   // no es una columna de comics: viene del JOIN con editoriales
    ) {
    }

    // tituloCompleto(): string -> "Sandman nº 3"
    public function tituloCompleto(): string
    {
        return "{$this->titulo} nº {$this->numero}";
    }

    // precioFormateado(): string -> "16,00 €" (coma decimal y punto de miles)
    public function precioFormateado(): string
    {
        return number_format($this->precio, 2, ',', '.') . ' €';
    }

    // estaLeido(): bool -> si Carlos ya lo ha leído
    public function estaLeido(): bool
    {
        return $this->leido;
    }
}
