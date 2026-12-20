<?php
/*
 * src/horarios.php — Los datos del bus (datos/horarios.json) y los cálculos con ellos.
 * Ninguna función de este fichero sabe nada de HTTP: reciben arrays y devuelven arrays.
 */
declare(strict_types=1);

// TODO: función cargarHorarios(string $fichero): array -> el JSON de los datos como array asociativo

// TODO: función buscarLinea(array $horarios, int $id): ?array -> la línea con ese id o null

// TODO: función resumenLinea(array $linea): array -> los campos de una línea que se ven en la lista y su enlace

// TODO: función buscarParada(array $horarios, int $id): ?array -> la parada con ese id o null

// TODO: función paradasDeLinea(array $horarios, array $linea): array -> sus paradas en orden, con los minutos desde la salida

// TODO: función normalizar(string $texto): string -> en minúsculas y sin tildes ("Vilaxoán" -> "vilaxoan")

// TODO: función buscarParadas(array $horarios, ?string $texto): array -> las paradas cuyo nome contiene el texto (todas si es null), con sus líneas

// TODO: funciones aMinutos("08:10") -> 490 y aHora(490) -> "08:10": con minutos desde las 00:00 es fácil sumar y comparar

// TODO: función tipoDeDia(DateTimeImmutable $fecha): string -> laborable (lunes a viernes), sabado o festivo (domingo)

// TODO: función proximosPasos(array $horarios, int $idParada, string $dia, int $desde, int $limite): array -> los próximos autobuses de todas las líneas, ordenados por hora
