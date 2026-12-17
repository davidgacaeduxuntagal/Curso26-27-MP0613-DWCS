<?php
/*
 * Comic.php — Un cómic de la colección
 *  Las propiedades se llaman igual que las columnas de la consulta: así PDO::FETCH_CLASS crea directamente un
 *  objeto Comic con los datos de cada fila (ver ComicRepositorio::comoComics()).
 */
// TODO: class Comic: una propiedad pública con tipo por cada columna (más nombreEditorial, del JOIN) y constructor con valores por defecto
    // TODO: tituloCompleto(): string -> "Sandman nº 3"
    // TODO: precioFormateado(): string -> "16,00 €" (coma decimal y punto de miles)
    // TODO: estaLeido(): bool -> si Carlos ya lo ha leído
