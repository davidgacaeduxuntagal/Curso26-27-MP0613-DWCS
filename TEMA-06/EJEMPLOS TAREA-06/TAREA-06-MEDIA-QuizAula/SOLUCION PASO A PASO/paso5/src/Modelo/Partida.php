<?php
/*
 * QuizAula\Modelo\Partida: una partida de un cuestionario, con su código de 6 cifras, la pregunta actual (numero) y
 * su estado. Los objetos son de solo lectura: los métodos que cambian el estado lo hacen en la base de datos con un
 * UPDATE ... WHERE estado = '...' y devuelven si ha cambiado (rowCount); para ver el estado nuevo, se vuelve a buscar.
 */
declare(strict_types=1);

namespace QuizAula\Modelo;

use LogicException;
use PDOException;
use QuizAula\Conexion;
use QuizAula\QuizException;

// final class Partida extends Conexion
final class Partida extends Conexion
{
    // CONSULTA: la partida con el título de su cuestionario y el total de preguntas (JOIN y subconsulta)
    private const CONSULTA = 'SELECT pa.id, pa.profesor_id, pa.cuestionario_id, c.titulo, pa.codigo, pa.numero, pa.estado,
            (SELECT COUNT(*) FROM preguntas pr WHERE pr.cuestionario_id = pa.cuestionario_id) AS total
        FROM partidas pa JOIN cuestionarios c ON c.id = pa.cuestionario_id';

    // constructor con promoción de propiedades readonly: id, profesorId, cuestionarioId, titulo, codigo, numero, total y estado (Estado)
    public function __construct(
        public readonly int $id,
        public readonly int $profesorId,
        public readonly int $cuestionarioId,
        public readonly string $titulo,
        public readonly string $codigo,
        public readonly int $numero,
        public readonly int $total,
        public readonly Estado $estado,
    ) {
    }

    // private static function una(string $condicion, array $parametros): ?self -> CONSULTA con esa condición (la más reciente)
    private static function una(string $condicion, array $parametros): ?self
    {
        $consulta = self::pdo()->prepare(self::CONSULTA . " WHERE $condicion ORDER BY pa.id DESC LIMIT 1");
        $consulta->execute($parametros);
        $fila = $consulta->fetch();
        if ($fila === false) {
            return null;
        }
        return new self((int) $fila['id'], (int) $fila['profesor_id'], (int) $fila['cuestionario_id'], $fila['titulo'],
            $fila['codigo'], (int) $fila['numero'], (int) $fila['total'], Estado::from($fila['estado']));
    }

    // public static function buscar(int $id): ?self
    public static function buscar(int $id): ?self
    {
        return self::una('pa.id = ?', [$id]);
    }

    // public static function ultimaDe(int $profesorId): ?self -> la última partida del profesor (haya terminado o no)
    public static function ultimaDe(int $profesorId): ?self
    {
        return self::una('pa.profesor_id = ?', [$profesorId]);
    }

    // public static function enCursoDe(int $profesorId): self -> su última partida si no ha terminado; si no, QuizException
    public static function enCursoDe(int $profesorId): self
    {
        $partida = self::ultimaDe($profesorId);
        if ($partida === null || !$partida->enCurso()) {
            throw new QuizException('No tienes ninguna partida en marcha.');
        }
        return $partida;
    }

    // public static function crear(int $profesorId, Cuestionario $cuestionario): self -> código aleatorio de 6 cifras; si ya existe (1062), se prueba otro
    public static function crear(int $profesorId, Cuestionario $cuestionario): self
    {
        $insertar = self::pdo()->prepare('INSERT INTO partidas (cuestionario_id, profesor_id, codigo) VALUES (?, ?, ?)');
        for ($intento = 1; ; $intento++) {
            $codigo = (string) random_int(100000, 999999);
            try {
                $insertar->execute([$cuestionario->id, $profesorId, $codigo]);
                break;
            } catch (PDOException $e) {
                if (($e->errorInfo[1] ?? 0) !== 1062 || $intento === 5) {
                    throw $e;                   // otro error, o mala suerte cinco veces seguidas
                }
            }
        }
        return self::buscar((int) self::pdo()->lastInsertId()) ?? throw new LogicException('Partida no encontrada');
    }

    // public function enCurso(): bool -> true si no ha terminado
    public function enCurso(): bool
    {
        return $this->estado !== Estado::Terminada;
    }

    // public function pregunta(): Pregunta -> la pregunta actual
    public function pregunta(): Pregunta
    {
        return Pregunta::buscar($this->cuestionarioId, $this->numero) ?? throw new LogicException('Pregunta no encontrada');
    }

    // private function cambiar(Estado $de, Estado $a): bool -> UPDATE ... WHERE id = ? AND estado = ?: solo cambia si estaba en el estado $de
    private function cambiar(Estado $de, Estado $a): bool
    {
        $consulta = self::pdo()->prepare('UPDATE partidas SET estado = ? WHERE id = ? AND estado = ?');
        $consulta->execute([$a->value, $this->id, $de->value]);
        return $consulta->rowCount() === 1;
    }

    // public function abrir(): bool -> de Espera a Abierta
    public function abrir(): bool
    {
        return $this->cambiar(Estado::Espera, Estado::Abierta);
    }

    // public function cerrar(): bool -> de Abierta a Cerrada
    public function cerrar(): bool
    {
        return $this->cambiar(Estado::Abierta, Estado::Cerrada);
    }

    // public function siguiente(): bool -> de Cerrada a la pregunta siguiente (en Espera) o, si era la última, a Terminada
    public function siguiente(): bool
    {
        if ($this->numero >= $this->total) {
            return $this->cambiar(Estado::Cerrada, Estado::Terminada);
        }
        $consulta = self::pdo()->prepare("UPDATE partidas SET numero = numero + 1, estado = 'espera'
            WHERE id = ? AND estado = 'cerrada'");
        $consulta->execute([$this->id]);
        return $consulta->rowCount() === 1;
    }

    // public function terminar(): bool -> a Terminada desde cualquier estado
    public function terminar(): bool
    {
        $consulta = self::pdo()->prepare("UPDATE partidas SET estado = 'terminada' WHERE id = ? AND estado <> 'terminada'");
        $consulta->execute([$this->id]);
        return $consulta->rowCount() === 1;
    }

    // public static function porCodigo(string $codigo): ?self -> la partida con ese código (para que entre el alumnado)
    public static function porCodigo(string $codigo): ?self
    {
        return self::una('pa.codigo = ?', [$codigo]);
    }

    // public function jugadores(): array -> los alias de los jugadores, por orden alfabético
    public function jugadores(): array
    {
        $consulta = self::pdo()->prepare('SELECT alias FROM jugadores WHERE partida_id = ? ORDER BY alias');
        $consulta->execute([$this->id]);
        return $consulta->fetchAll(\PDO::FETCH_COLUMN);
    }

    // public function recuento(): array -> respuestas a la pregunta actual por opción: ['a' => ['n' => 1, 'porcentaje' => 50], ...]
    public function recuento(): array
    {
        $consulta = self::pdo()->prepare('SELECT r.opcion, COUNT(*) AS n
            FROM respuestas r JOIN jugadores j ON j.id = r.jugador_id
            WHERE j.partida_id = ? AND r.pregunta_id = ?
            GROUP BY r.opcion');
        $consulta->execute([$this->id, $this->pregunta()->id]);
        $cuantas = array_fill_keys(Pregunta::OPCIONES, 0);
        foreach ($consulta->fetchAll() as $fila) {
            $cuantas[$fila['opcion']] = (int) $fila['n'];
        }
        $total = array_sum($cuantas);
        $recuento = [];
        foreach ($cuantas as $opcion => $n) {
            $recuento[$opcion] = ['n' => $n, 'porcentaje' => $total === 0 ? 0 : (int) round(100 * $n / $total)];
        }
        return $recuento;
    }

    // public function clasificacion(): array -> [['alias' => ..., 'puntos' => ...], ...] de más a menos puntos; mientras la pregunta está abierta, sin contar sus puntos (no se desvela quién acierta)
    public function clasificacion(): array
    {
        $oculta = $this->estado === Estado::Abierta ? $this->pregunta()->id : 0;
        $consulta = self::pdo()->prepare('SELECT j.alias, COALESCE(SUM(r.puntos), 0) AS puntos
            FROM jugadores j LEFT JOIN respuestas r ON r.jugador_id = j.id AND r.pregunta_id <> ?
            WHERE j.partida_id = ?
            GROUP BY j.id, j.alias
            ORDER BY puntos DESC, j.alias');
        $consulta->execute([$oculta, $this->id]);
        return array_map(fn(array $fila) => ['alias' => $fila['alias'], 'puntos' => (int) $fila['puntos']],
            $consulta->fetchAll());
    }
}
