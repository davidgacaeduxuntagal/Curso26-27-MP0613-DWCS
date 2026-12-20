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

// función buscarParada(array $horarios, int $id): ?array -> la parada con ese id o null
function buscarParada(array $horarios, int $id): ?array
{
    foreach ($horarios['paradas'] as $parada) {
        if ($parada['id'] === $id) {
            return $parada;
        }
    }
    return null;
}

// función paradasDeLinea(array $horarios, array $linea): array -> sus paradas en orden, con los minutos desde la salida
function paradasDeLinea(array $horarios, array $linea): array
{
    $resultado = [];
    foreach ($linea['paradas'] as $posicion => $paso) {
        $parada = buscarParada($horarios, $paso['parada']);
        $resultado[] = [
            'orden' => $posicion + 1,
            'id' => $parada['id'],
            'nome' => $parada['nome'],
            'lat' => $parada['lat'],
            'lon' => $parada['lon'],
            'minutos' => $paso['minutos'],
            'enlace' => "/api/v1/paradas/{$parada['id']}/proximos",
        ];
    }
    return $resultado;
}

// función normalizar(string $texto): string -> en minúsculas y sin tildes ("Vilaxoán" -> "vilaxoan")
function normalizar(string $texto): string
{
    $sinTildes = ['á' => 'a', 'é' => 'e', 'í' => 'i', 'ó' => 'o', 'ú' => 'u', 'ü' => 'u',
                  'à' => 'a', 'è' => 'e', 'ì' => 'i', 'ò' => 'o', 'ù' => 'u', 'ï' => 'i'];
    return strtr(mb_strtolower(trim($texto), 'UTF-8'), $sinTildes);
}

// función buscarParadas(array $horarios, ?string $texto): array -> las paradas cuyo nome contiene el texto (todas si es null), con sus líneas
function buscarParadas(array $horarios, ?string $texto): array
{
    $buscado = $texto === null ? '' : normalizar($texto);
    $resultado = [];
    foreach ($horarios['paradas'] as $parada) {
        if ($buscado !== '' && !str_contains(normalizar($parada['nome']), $buscado)) {
            continue;
        }
        $lineas = [];
        foreach ($horarios['lineas'] as $linea) {
            if (in_array($parada['id'], array_column($linea['paradas'], 'parada'), true)) {
                $lineas[] = $linea['codigo'];
            }
        }
        $resultado[] = $parada + ['lineas' => $lineas, 'enlace' => "/api/v1/paradas/{$parada['id']}/proximos"];
    }
    return $resultado;
}

// funciones aMinutos("08:10") -> 490 y aHora(490) -> "08:10": con minutos desde las 00:00 es fácil sumar y comparar
function aMinutos(string $hora): int
{
    [$horas, $minutos] = explode(':', $hora);
    return (int) $horas * 60 + (int) $minutos;
}

function aHora(int $minutos): string
{
    return sprintf('%02d:%02d', intdiv($minutos, 60), $minutos % 60);
}

// función tipoDeDia(DateTimeImmutable $fecha): string -> laborable (lunes a viernes), sabado o festivo (domingo)
function tipoDeDia(DateTimeImmutable $fecha): string
{
    return match ((int) $fecha->format('N')) {   // N: 1 = lunes ... 7 = domingo
        6 => 'sabado',
        7 => 'festivo',
        default => 'laborable',
    };
}

// función proximosPasos(array $horarios, int $idParada, string $dia, int $desde, int $limite): array -> los próximos autobuses de todas las líneas, ordenados por hora
function proximosPasos(array $horarios, int $idParada, string $dia, int $desde, int $limite): array
{
    $pasos = [];
    foreach ($horarios['lineas'] as $linea) {
        foreach ($linea['paradas'] as $paso) {
            if ($paso['parada'] !== $idParada) {
                continue;
            }
            // hora de paso por la parada = hora de salida + minutos desde la salida
            foreach ($linea['salidas'][$dia] as $salida) {
                $hora = aMinutos($salida) + $paso['minutos'];
                if ($hora >= $desde) {
                    $pasos[] = [
                        'hora' => aHora($hora),
                        'minutos' => $hora - $desde,
                        'linea' => $linea['codigo'],
                        'nome_linea' => $linea['nome'],
                        'destino' => $linea['destino'],
                        'color' => $linea['color'],
                    ];
                }
            }
        }
    }
    usort($pasos, fn(array $a, array $b): int => [$a['hora'], $a['linea']] <=> [$b['hora'], $b['linea']]);
    return array_slice($pasos, 0, $limite);
}
