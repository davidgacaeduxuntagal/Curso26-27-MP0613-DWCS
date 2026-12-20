<?php
/*
 * Perdidos\ObjetoRepositorio: todo el SQL de la tabla objetos. Las páginas de public/ no escriben SQL: piden
 * los datos al repositorio y reciben objetos Objeto. Recibe la conexión en el constructor (composición).
 */
// tipos estrictos, namespace Perdidos y las clases que se usan
declare(strict_types=1);

namespace Perdidos;

use PDO;

// final class ObjetoRepositorio: un método por cada consulta
final class ObjetoRepositorio
{
    // __construct(private readonly PDO $pdo) -> promoción de propiedades: la conexión que usarán todos los métodos
    public function __construct(private readonly PDO $pdo)
    {
    }

    // public function listar(?string $categoria, ?string $estado, string $texto): array -> objetos filtrados, los más recientes primero
    public function listar(?string $categoria = null, ?string $estado = null, string $texto = ''): array
    {
        // la consulta se construye con las condiciones que hagan falta; los VALORES van siempre como parámetros
        $condiciones = [];
        $parametros = [];
        if ($categoria !== null) {
            $condiciones[] = 'categoria = :categoria';
            $parametros['categoria'] = $categoria;
        }
        if ($estado !== null) {
            $condiciones[] = 'estado = :estado';
            $parametros['estado'] = $estado;
        }
        if ($texto !== '') {
            // % y _ son comodines de LIKE: se escapan con \ para que "%" busque un % de verdad
            $patron = '%' . addcslashes($texto, '%_\\') . '%';
            // con preparadas reales (EMULATE_PREPARES false) no se puede repetir un parámetro: :texto1 y :texto2
            $condiciones[] = '(descripcion LIKE :texto1 OR lugar LIKE :texto2)';
            $parametros['texto1'] = $patron;
            $parametros['texto2'] = $patron;
        }
        $sql = 'SELECT * FROM objetos';
        if ($condiciones !== []) {
            $sql .= ' WHERE ' . implode(' AND ', $condiciones);
        }
        $consulta = $this->pdo->prepare($sql . ' ORDER BY fecha_hallazgo DESC, id DESC');
        $consulta->execute($parametros);
        // cada fila (array asociativo) se convierte en un Objeto: Objeto::desdeFila(...) es la función como valor
        return array_map(Objeto::desdeFila(...), $consulta->fetchAll());
    }

    // public function contar(): int -> cuántos objetos hay en la tabla
    public function contar(): int
    {
        return (int) $this->pdo->query('SELECT COUNT(*) FROM objetos')->fetchColumn();
    }

    // public function borrarTodo(): void -> DELETE (y no TRUNCATE, que no se puede deshacer dentro de una transacción)
    public function borrarTodo(): void
    {
        $this->pdo->exec('DELETE FROM objetos');
    }

    // public function insertar(Objeto $objeto): void -> INSERT preparado (las fechas, como texto AAAA-MM-DD)
    public function insertar(Objeto $objeto): void
    {
        $consulta = $this->pdo->prepare(
            'INSERT INTO objetos (codigo, descripcion, categoria, lugar, fecha_hallazgo, estado, devuelto_a, fecha_devolucion)
             VALUES (:codigo, :descripcion, :categoria, :lugar, :fecha_hallazgo, :estado, :devuelto_a, :fecha_devolucion)'
        );
        $consulta->execute([
            'codigo'           => $objeto->codigo,
            'descripcion'      => $objeto->descripcion,
            'categoria'        => $objeto->categoria,
            'lugar'            => $objeto->lugar,
            'fecha_hallazgo'   => $objeto->fechaHallazgo->format('Y-m-d'),
            'estado'           => $objeto->estado,
            'devuelto_a'       => $objeto->devueltoA,
            'fecha_devolucion' => $objeto->fechaDevolucion?->format('Y-m-d'),
        ]);
    }

    // public function buscarPorCodigo(string $codigo): ?Objeto -> el objeto con ese código (o null si no existe)
    public function buscarPorCodigo(string $codigo): ?Objeto
    {
        $consulta = $this->pdo->prepare('SELECT * FROM objetos WHERE codigo = :codigo');
        $consulta->execute(['codigo' => $codigo]);
        $fila = $consulta->fetch();
        return $fila === false ? null : Objeto::desdeFila($fila);
    }

    // public function codigoNuevo(): string -> un código EAN-13 que todavía no tiene ningún objeto
    public function codigoNuevo(): string
    {
        do {
            $codigo = Etiqueta::nuevoCodigo();
        } while ($this->buscarPorCodigo($codigo) !== null);
        return $codigo;
    }

    // public function marcarDevuelto(string $codigo, string $persona): bool -> UPDATE solo si sigue en custodia; true si ha cambiado
    public function marcarDevuelto(string $codigo, string $persona): bool
    {
        // la condición estado = 'custodia' impide devolverlo dos veces (aunque se envíe el formulario dos veces a la vez)
        $consulta = $this->pdo->prepare(
            "UPDATE objetos SET estado = 'devuelto', devuelto_a = :persona, fecha_devolucion = CURDATE()
             WHERE codigo = :codigo AND estado = 'custodia'"
        );
        $consulta->execute(['persona' => $persona, 'codigo' => $codigo]);
        // rowCount(): filas cambiadas (0 si el código no existe o si ya estaba devuelto)
        return $consulta->rowCount() === 1;
    }

    // public function contarPorEstado(): array -> ['custodia' => 14, 'devuelto' => 6] con COUNT(*) y GROUP BY
    public function contarPorEstado(): array
    {
        $filas = $this->pdo->query('SELECT estado, COUNT(*) FROM objetos GROUP BY estado')
            ->fetchAll(PDO::FETCH_KEY_PAIR);                     // [estado => total]
        // si no hay ninguno devuelto, GROUP BY no da esa fila: se parte de 0 para los dos estados
        $totales = array_fill_keys(Objeto::ESTADOS, 0);
        foreach ($filas as $estado => $total) {
            $totales[$estado] = (int) $total;
        }
        return $totales;
    }
}
