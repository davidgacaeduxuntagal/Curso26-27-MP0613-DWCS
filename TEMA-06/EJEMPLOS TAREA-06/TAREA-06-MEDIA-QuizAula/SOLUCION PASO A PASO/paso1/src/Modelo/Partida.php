<?php
/*
 * QuizAula\Modelo\Partida: una partida de un cuestionario, con su código de 6 cifras, la pregunta actual (numero) y
 * su estado. Los objetos son de solo lectura: los métodos que cambian el estado lo hacen en la base de datos con un
 * UPDATE ... WHERE estado = '...' y devuelven si ha cambiado (rowCount); para ver el estado nuevo, se vuelve a buscar.
 */

// TODO: final class Partida extends Conexion
    // TODO: CONSULTA: la partida con el título de su cuestionario y el total de preguntas (JOIN y subconsulta)
    // TODO: constructor con promoción de propiedades readonly: id, profesorId, cuestionarioId, titulo, codigo, numero, total y estado (Estado)
    // TODO: private static function una(string $condicion, array $parametros): ?self -> CONSULTA con esa condición (la más reciente)
    // TODO: public static function buscar(int $id): ?self
    // TODO: public static function ultimaDe(int $profesorId): ?self -> la última partida del profesor (haya terminado o no)
    // TODO: public static function enCursoDe(int $profesorId): self -> su última partida si no ha terminado; si no, QuizException
    // TODO: public static function crear(int $profesorId, Cuestionario $cuestionario): self -> código aleatorio de 6 cifras; si ya existe (1062), se prueba otro
    // TODO: public function enCurso(): bool -> true si no ha terminado
    // TODO: public function pregunta(): Pregunta -> la pregunta actual
    // TODO: private function cambiar(Estado $de, Estado $a): bool -> UPDATE ... WHERE id = ? AND estado = ?: solo cambia si estaba en el estado $de
    // TODO: public function abrir(): bool -> de Espera a Abierta
    // TODO: public function cerrar(): bool -> de Abierta a Cerrada
    // TODO: public function siguiente(): bool -> de Cerrada a la pregunta siguiente (en Espera) o, si era la última, a Terminada
    // TODO: public function terminar(): bool -> a Terminada desde cualquier estado
    // TODO: public static function porCodigo(string $codigo): ?self -> la partida con ese código (para que entre el alumnado)
    // TODO: public function jugadores(): array -> los alias de los jugadores, por orden alfabético
    // TODO: public function recuento(): array -> respuestas a la pregunta actual por opción: ['a' => ['n' => 1, 'porcentaje' => 50], ...]
    // TODO: public function clasificacion(): array -> [['alias' => ..., 'puntos' => ...], ...] de más a menos puntos; mientras la pregunta está abierta, sin contar sus puntos (no se desvela quién acierta)
