<?php
/*
 * Perdidos\ObjetoRepositorio: todo el SQL de la tabla objetos. Las páginas de public/ no escriben SQL: piden
 * los datos al repositorio y reciben objetos Objeto. Recibe la conexión en el constructor (composición).
 */
// TODO: tipos estrictos, namespace Perdidos y las clases que se usan

// TODO: final class ObjetoRepositorio: un método por cada consulta
    // TODO: __construct(private readonly PDO $pdo) -> promoción de propiedades: la conexión que usarán todos los métodos
    // TODO: public function listar(?string $categoria, ?string $estado, string $texto): array -> objetos filtrados, los más recientes primero
    // TODO: public function contar(): int -> cuántos objetos hay en la tabla
    // TODO: public function borrarTodo(): void -> DELETE (y no TRUNCATE, que no se puede deshacer dentro de una transacción)
    // TODO: public function insertar(Objeto $objeto): void -> INSERT preparado (las fechas, como texto AAAA-MM-DD)
    // TODO: public function buscarPorCodigo(string $codigo): ?Objeto -> el objeto con ese código (o null si no existe)
    // TODO: public function codigoNuevo(): string -> un código EAN-13 que todavía no tiene ningún objeto
    // TODO: public function marcarDevuelto(string $codigo, string $persona): bool -> UPDATE solo si sigue en custodia; true si ha cambiado
    // TODO: public function contarPorEstado(): array -> ['custodia' => 14, 'devuelto' => 6] con COUNT(*) y GROUP BY
