<?php
/*
 * >>> PASO 5 de 6: alta con validación (errores y valores en la sesión), número de serie repetido y código único <<<
 *
 * Clases\Equipo: hereda de Conexion y tiene todas las consultas de la tabla equipos (las páginas no escriben SQL).
 */
namespace Clases;

use DateTime;

// class Equipo extends Conexion: tipos y aulas posibles y un método por cada consulta
class Equipo extends Conexion
{
    // constantes TIPOS (los del ENUM de la tabla) y AULAS
    public const TIPOS = ['Portátil', 'Sobremesa', 'Monitor', 'Impresora', 'Proyector'];
    public const AULAS = ['A-01', 'A-02', 'B-11', 'B-12', 'Biblioteca', 'Departamento'];

    // public function hayEquipos(): bool -> ¿tiene filas la tabla?
    public function hayEquipos(): bool
    {
        return (int) self::$pdo->query('SELECT COUNT(*) FROM equipos')->fetchColumn() > 0;
    }

    // public function listar(?string $aula): array -> equipos (de un aula o de todas) ordenados por aula y tipo
    public function listar(?string $aula = null): array
    {
        $sql = 'SELECT * FROM equipos';
        $parametros = [];
        if ($aula !== null) {
            $sql .= ' WHERE aula = :aula';
            $parametros[':aula'] = $aula;
        }
        $consulta = self::$pdo->prepare($sql . ' ORDER BY aula, tipo, marca, modelo');
        $consulta->execute($parametros);
        return $consulta->fetchAll();
    }

    // public function contarPorAula(): array -> ['A-01' => 4, 'B-11' => 2, ...]
    public function contarPorAula(): array
    {
        $filas = self::$pdo->query('SELECT aula, COUNT(*) AS total FROM equipos GROUP BY aula')->fetchAll();
        return array_column($filas, 'total', 'aula');
    }

    // public function borrarTodo(): void -> vacía la tabla (y reinicia los id)
    public function borrarTodo(): void
    {
        self::$pdo->exec('TRUNCATE TABLE equipos');
    }

    // public function insertar(array $datos): void -> INSERT preparado (numero_serie '' se guarda como NULL)
    public function insertar(array $datos): void
    {
        $consulta = self::$pdo->prepare(
            'INSERT INTO equipos (codigo, tipo, marca, modelo, aula, fecha_alta, numero_serie)
             VALUES (:codigo, :tipo, :marca, :modelo, :aula, :fecha_alta, :numero_serie)'
        );
        $consulta->execute([
            ':codigo'       => $datos['codigo'],
            ':tipo'         => $datos['tipo'],
            ':marca'        => $datos['marca'],
            ':modelo'       => $datos['modelo'],
            ':aula'         => $datos['aula'],
            ':fecha_alta'   => $datos['fecha_alta'],
            ':numero_serie' => $datos['numero_serie'] === '' ? null : $datos['numero_serie'],
        ]);
    }

    // public function existe(string $columna, string $valor): bool -> ¿hay ya un equipo con ese código o número de serie?
    public function existe(string $columna, string $valor): bool
    {
        // el nombre de una columna no puede ir como parámetro: se comprueba contra una lista fija
        if (!in_array($columna, ['codigo', 'numero_serie'], true)) {
            return false;
        }
        $consulta = self::$pdo->prepare("SELECT COUNT(*) FROM equipos WHERE $columna = :valor");
        $consulta->execute([':valor' => $valor]);
        return (int) $consulta->fetchColumn() > 0;
    }

    // public function nuevoCodigo(): string -> "RD" + año (2 cifras) + 6 cifras al azar que no esté en la tabla
    public function nuevoCodigo(): string
    {
        do {
            $codigo = 'RD' . date('y') . str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        } while ($this->existe('codigo', $codigo));
        return $codigo;
    }

    // public function buscar(int $id): ?object -> el equipo con ese id (o null)
    public function buscar(int $id): ?object
    {
        $consulta = self::$pdo->prepare('SELECT * FROM equipos WHERE id = :id');
        $consulta->execute([':id' => $id]);
        return $consulta->fetch() ?: null;
    }

    // public function borrar(int $id): void -> DELETE preparado
    public function borrar(int $id): void
    {
        $consulta = self::$pdo->prepare('DELETE FROM equipos WHERE id = :id');
        $consulta->execute([':id' => $id]);
    }

    // public static function validar(array $datos): array -> errores de cada campo (vacío si todo está bien)
    public static function validar(array $datos): array
    {
        $errores = [];
        if (!in_array($datos['tipo'], self::TIPOS, true)) {
            $errores['tipo'] = 'Elige un tipo de la lista.';
        }
        if (mb_strlen($datos['marca']) < 2 || mb_strlen($datos['marca']) > 30) {
            $errores['marca'] = 'La marca debe tener entre 2 y 30 caracteres.';
        }
        if ($datos['modelo'] === '' || mb_strlen($datos['modelo']) > 40) {
            $errores['modelo'] = 'El modelo debe tener entre 1 y 40 caracteres.';
        }
        if (!in_array($datos['aula'], self::AULAS, true)) {
            $errores['aula'] = 'Elige un aula de la lista.';
        }
        // fecha AAAA-MM-DD real, desde el año 2000 y no posterior a hoy
        $fecha = DateTime::createFromFormat('!Y-m-d', $datos['fecha_alta']);
        if ($fecha === false || $fecha->format('Y-m-d') !== $datos['fecha_alta']
            || $datos['fecha_alta'] < '2000-01-01' || $datos['fecha_alta'] > date('Y-m-d')) {
            $errores['fecha_alta'] = 'La fecha de alta debe ser una fecha real entre el 01/01/2000 y hoy.';
        }
        // el número de serie es opcional: letras mayúsculas, cifras y guiones
        if ($datos['numero_serie'] !== '' && !preg_match('/^[A-Z0-9-]{4,20}$/', $datos['numero_serie'])) {
            $errores['numero_serie'] = 'El número de serie debe tener de 4 a 20 letras, cifras o guiones.';
        }
        return $errores;
    }
}
