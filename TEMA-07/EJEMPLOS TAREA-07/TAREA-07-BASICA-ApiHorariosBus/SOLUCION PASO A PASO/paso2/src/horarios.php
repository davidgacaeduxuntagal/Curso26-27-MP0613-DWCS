<?php
/*
 * src/horarios.php — Los datos del bus (datos/horarios.json) y los cálculos con ellos.
 * Ninguna función de este fichero sabe nada de HTTP: reciben arrays y devuelven arrays.
 */
declare(strict_types=1);

// función cargarHorarios(string $fichero): array -> el JSON de los datos como array asociativo
function cargarHorarios(string $fichero): array
{
    if (!is_file($fichero)) {
        throw new RuntimeException("No existe el fichero de datos $fichero");
    }
    // JSON_THROW_ON_ERROR: si el fichero está mal escrito, excepción (el controlador frontal responde 500)
    return json_decode((string) file_get_contents($fichero), true, 512, JSON_THROW_ON_ERROR);
}

// función buscarLinea(array $horarios, int $id): ?array -> la línea con ese id o null
function buscarLinea(array $horarios, int $id): ?array
{
    foreach ($horarios['lineas'] as $linea) {
        if ($linea['id'] === $id) {
            return $linea;
        }
    }
    return null;
}

// función resumenLinea(array $linea): array -> los campos de una línea que se ven en la lista y su enlace
function resumenLinea(array $linea): array
{
    return [
        'id' => $linea['id'],
        'codigo' => $linea['codigo'],
        'nome' => $linea['nome'],
        'destino' => $linea['destino'],
        'color' => $linea['color'],
        'num_paradas' => count($linea['paradas']),
        'enlace' => "/api/v1/lineas/{$linea['id']}",
    ];
}

// TODO: función buscarParada(array $horarios, int $id): ?array -> la parada con ese id o null

// TODO: función paradasDeLinea(array $horarios, array $linea): array -> sus paradas en orden, con los minutos desde la salida

// TODO: función normalizar(string $texto): string -> en minúsculas y sin tildes ("Vilaxoán" -> "vilaxoan")

// TODO: función buscarParadas(array $horarios, ?string $texto): array -> las paradas cuyo nome contiene el texto (todas si es null), con sus líneas

// TODO: funciones aMinutos("08:10") -> 490 y aHora(490) -> "08:10": con minutos desde las 00:00 es fácil sumar y comparar

// TODO: función tipoDeDia(DateTimeImmutable $fecha): string -> laborable (lunes a viernes), sabado o festivo (domingo)

// TODO: función proximosPasos(array $horarios, int $idParada, string $dia, int $desde, int $limite): array -> los próximos autobuses de todas las líneas, ordenados por hora
