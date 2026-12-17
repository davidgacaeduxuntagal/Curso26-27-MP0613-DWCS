<?php
declare(strict_types=1);

/**
 * Producto — Tabla "productos": los atributos de un producto, sus setters y un método por cada operación del
 * CRUD (create, read, update, delete), además de recuperarProductos() y existeNombreCorto().
 *
 * Los métodos no capturan las PDOException: las deja subir a la página, que decide qué mensaje mostrar.
 */
class Producto extends Conexion
{
    private ?int $id = null;
    private string $nombre = '';
    private string $nombre_corto = '';
    private float $pvp = 0.0;
    private string $familia = '';
    private ?string $descripcion = null;

    // setters
    public function setId(int $id): void { $this->id = $id; }
    public function setNombre(string $nombre): void { $this->nombre = $nombre; }
    public function setNombre_corto(string $nombre_corto): void { $this->nombre_corto = $nombre_corto; }
    public function setPvp(float $pvp): void { $this->pvp = $pvp; }
    public function setFamilia(string $familia): void { $this->familia = $familia; }
    public function setDescripcion(?string $descripcion): void { $this->descripcion = $descripcion; }

    // 1.- Create: inserta el producto y devuelve su id
    public function create(): int
    {
        $stmt = $this->conexion->prepare('INSERT INTO productos (nombre, nombre_corto, pvp, familia, descripcion)
                                          VALUES (:n, :nc, :p, :f, :d)');
        $stmt->execute([':n' => $this->nombre, ':nc' => $this->nombre_corto, ':p' => $this->pvp,
                        ':f' => $this->familia, ':d' => $this->descripcion]);
        return $this->id = (int) $this->conexion->lastInsertId();
    }

    // 2.- Read: el producto con el id indicado, o null si no existe (fetch: como mucho hay una fila)
    public function read(): ?object
    {
        $stmt = $this->conexion->prepare('SELECT * FROM productos WHERE id = :i');
        $stmt->execute([':i' => $this->id]);
        return $stmt->fetch() ?: null;
    }

    // 3.- Update
    public function update(): void
    {
        $stmt = $this->conexion->prepare('UPDATE productos SET nombre = :n, nombre_corto = :nc, pvp = :p,
                                          familia = :f, descripcion = :d WHERE id = :i');
        $stmt->execute([':i' => $this->id, ':n' => $this->nombre, ':nc' => $this->nombre_corto,
                        ':p' => $this->pvp, ':f' => $this->familia, ':d' => $this->descripcion]);
    }

    // 4.- Delete: devuelve true si se ha borrado alguna fila
    public function delete(): bool
    {
        $stmt = $this->conexion->prepare('DELETE FROM productos WHERE id = :i');
        $stmt->execute([':i' => $this->id]);
        return $stmt->rowCount() > 0;
    }

    // Todos los productos ordenados por nombre
    public function recuperarProductos(): array
    {
        return $this->conexion->query('SELECT * FROM productos ORDER BY nombre')->fetchAll();
    }

    // ¿Existe ya ese nombre corto (columna UNIQUE)? Al crear se mira en todos los productos;
    // al actualizar, en todos menos en el que se está modificando.
    public function existeNombreCorto(string $nc): bool
    {
        if ($this->id === null) {
            $stmt = $this->conexion->prepare('SELECT COUNT(*) FROM productos WHERE nombre_corto = :nc');
            $stmt->execute([':nc' => $nc]);
        } else {
            $stmt = $this->conexion->prepare('SELECT COUNT(*) FROM productos WHERE nombre_corto = :nc AND id <> :i');
            $stmt->execute([':nc' => $nc, ':i' => $this->id]);
        }
        return $stmt->fetchColumn() > 0;   // COUNT(*): más fiable que rowCount() en un SELECT
    }
}
