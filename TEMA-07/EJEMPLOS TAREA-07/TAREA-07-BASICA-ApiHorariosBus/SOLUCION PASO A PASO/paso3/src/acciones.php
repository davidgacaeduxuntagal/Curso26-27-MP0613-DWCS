<?php
/*
 * src/acciones.php — Una función por ruta de la API.
 * Todas reciben los datos y el {id} de la ruta (null si no tiene) y devuelven el array que se envía como JSON;
 * si algo va mal lanzan ErrorApi (404 si no existe el recurso, 400 si un parámetro no es válido).
 */
declare(strict_types=1);

// accionIndice: GET /api/v1 -> nombre del servicio, fecha de los datos y enlaces a las colecciones
function accionIndice(array $horarios, ?int $id): array
{
    return [
        'nome' => "API de horarios do bus urbano de {$horarios['concello']}",
        'version' => '1',
        'actualizado' => $horarios['actualizado'],
        'licencia' => $horarios['licencia'],
        'enlaces' => [
            'lineas' => '/api/v1/lineas',
            'paradas' => '/api/v1/paradas',
            'documentacion' => '/openapi.yaml',
            'web' => '/horarios.html',
        ],
    ];
}

// accionLineas: GET /api/v1/lineas -> {total, datos: [resumen de cada línea]}
function accionLineas(array $horarios, ?int $id): array
{
    $datos = array_map('resumenLinea', $horarios['lineas']);
    return ['total' => count($datos), 'datos' => $datos];
}

// accionLinea: GET /api/v1/lineas/{id} -> la línea con sus salidas de cada tipo de día (404 si no existe)
function accionLinea(array $horarios, ?int $id): array
{
    $linea = buscarLinea($horarios, (int) $id);
    if ($linea === null) {
        throw new ErrorApi(404, 'No encontrado', "No existe la línea $id");
    }
    $resumen = resumenLinea($linea);
    unset($resumen['enlace']);
    return $resumen + [
        'salidas' => $linea['salidas'],
        'enlaces' => ['paradas' => "/api/v1/lineas/$id/paradas"],
    ];
}

// accionParadasLinea: GET /api/v1/lineas/{id}/paradas -> las paradas de la línea en orden (404 si no existe)
function accionParadasLinea(array $horarios, ?int $id): array
{
    $linea = buscarLinea($horarios, (int) $id);
    if ($linea === null) {
        throw new ErrorApi(404, 'No encontrado', "No existe la línea $id");
    }
    $datos = paradasDeLinea($horarios, $linea);
    return [
        'linea' => ['id' => $linea['id'], 'codigo' => $linea['codigo'], 'nome' => $linea['nome']],
        'total' => count($datos),
        'datos' => $datos,
    ];
}

// accionParadas: GET /api/v1/paradas?nome=texto -> búsqueda sin distinguir mayúsculas ni tildes (400 si el texto no vale)
function accionParadas(array $horarios, ?int $id): array
{
    $nome = parametro('nome');
    if ($nome !== null) {
        $nome = trim($nome);
        $largo = mb_check_encoding($nome, 'UTF-8') ? mb_strlen($nome, 'UTF-8') : 0;
        if ($largo < 2 || $largo > 40) {
            throw new ErrorApi(400, 'Parámetros no válidos', 'Escribe entre 2 y 40 letras del nombre de la parada',
                ['nome' => 'Debe tener entre 2 y 40 caracteres']);
        }
    }
    $datos = buscarParadas($horarios, $nome);
    return ['total' => count($datos), 'datos' => $datos];
}

// accionProximos: GET /api/v1/paradas/{id}/proximos?dia=&desde=&limite= -> próximos autobuses (404 parada, 400 parámetros)
function accionProximos(array $horarios, ?int $id): array
{
    $parada = buscarParada($horarios, (int) $id);
    if ($parada === null) {
        throw new ErrorApi(404, 'No encontrado', "No existe la parada $id");
    }
    // Sin dia ni desde: el tipo de día y la hora de ahora
    $ahora = new DateTimeImmutable('now', new DateTimeZone(ZONA_HORARIA));
    $dia = parametro('dia') ?? tipoDeDia($ahora);
    $desde = parametro('desde') ?? $ahora->format('H:i');
    $limite = parametro('limite') ?? (string) LIMITE_POR_DEFECTO;

    // Se comprueban todos los parámetros y se devuelven todos los errores a la vez
    $errores = [];
    if (!in_array($dia, TIPOS_DIA, true)) {
        $errores['dia'] = 'Debe ser ' . implode(', ', TIPOS_DIA);
    }
    if (!preg_match('/^([01]\d|2[0-3]):[0-5]\d$/D', $desde)) {
        $errores['desde'] = 'Debe ser una hora HH:MM entre 00:00 y 23:59';
    }
    $limite = filter_var($limite, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => LIMITE_MAXIMO]]);
    if ($limite === false) {
        $errores['limite'] = 'Debe ser un número entero entre 1 y ' . LIMITE_MAXIMO;
    }
    if ($errores !== []) {
        throw new ErrorApi(400, 'Parámetros no válidos', 'Revisa los parámetros de la consulta', $errores);
    }

    $datos = proximosPasos($horarios, $parada['id'], $dia, aMinutos($desde), $limite);
    return [
        'parada' => ['id' => $parada['id'], 'nome' => $parada['nome']],
        'dia' => $dia,
        'desde' => $desde,
        'total' => count($datos),
        'datos' => $datos,
    ];
}
