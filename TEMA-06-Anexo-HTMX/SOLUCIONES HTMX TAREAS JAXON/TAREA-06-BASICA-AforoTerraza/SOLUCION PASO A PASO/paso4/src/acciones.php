<?php
/*
 * src/acciones.php: lo que hacen los botones «Reiniciar», «Entra un grupo» y «Sale un grupo». Solo funciones:
 * no escriben nada ni mandan cabeceras; devuelven el resultado y public/index.php decide qué contestar (un
 * fragmento de HTML si la petición es de htmx, o la página entera / una redirección si no hay JavaScript).
 *
 * Todo lo que reciben viene del cliente (cualquiera puede mandar otro POST con curl o desde la pestaña Red del
 * navegador): se valida aquí, aunque el formulario ya ponga límites (required, min, max).
 */
declare(strict_types=1);

// función reiniciar(): array -> guarda el estado inicial (terraza vacía, sin movimientos) y lo devuelve
function reiniciar(): array
{
    $estado = estadoInicial();
    guardarEstado($estado);                         // no depende de lo que hubiera: basta con escribir
    return $estado;
}

// función validarCamarero(mixed $camarero): ?string -> el nombre si es uno de CAMAREROS; si no, null
function validarCamarero(mixed $camarero): ?string
{
    return is_string($camarero) && in_array($camarero, CAMAREROS, true) ? $camarero : null;
}

// función validarPersonas(mixed $personas): ?int -> un entero de 1 a MAX_GRUPO; si no, null
function validarPersonas(mixed $personas): ?int
{
    // De un formulario llega siempre un string ("4"), pero con personas[]=4 en el POST llega un array.
    if (!is_string($personas)) {
        return null;
    }
    $n = filter_var($personas, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => MAX_GRUPO]]);
    return $n === false ? null : $n;
}

// función moverGrupo(string $tipo, mixed $camarero, mixed $personas): array -> entra ('entra') o sale ('sale') un grupo
/**
 * Devuelve ['estado' => ..., 'movimiento' => ..., 'aviso' => ...]:
 *  - si el camarero o las personas no valen: estado null (no se ha tocado el fichero), movimiento null y el aviso;
 *  - si no caben o no hay tantas personas: el estado leído (para poner el panel al día), movimiento null y el aviso;
 *  - si todo va bien: el estado nuevo, el movimiento guardado y aviso ''.
 */
function moverGrupo(string $tipo, mixed $camarero, mixed $personas): array
{
    // 1) validar lo que llega del navegador
    $nombre = validarCamarero($camarero);
    if ($nombre === null) {
        return ['estado' => null, 'movimiento' => null, 'aviso' => 'Elige quién eres en la lista de camareros.'];
    }
    $n = validarPersonas($personas);
    if ($n === null) {
        return ['estado' => null, 'movimiento' => null,
                'aviso' => 'El grupo tiene que ser de 1 a ' . MAX_GRUPO . ' personas.'];
    }

    // 2) con el fichero bloqueado: leer, comprobar que se puede, cambiar y guardar
    $fichero = abrirParaCambiar();
    $estado = leerAbierto($fichero);
    $ocupacion = $estado['ocupacion'];
    $aviso = '';
    if ($tipo === 'entra' && $ocupacion + $n > AFORO) {
        $aviso = "No hay sitio para un grupo de $n: quedan " . (AFORO - $ocupacion) . ' plazas libres.';
    } elseif ($tipo === 'sale' && $n > $ocupacion) {
        $aviso = "No pueden salir $n personas: en la terraza hay $ocupacion.";
    }
    if ($aviso !== '') {
        cerrar($fichero);                           // sin guardar nada
        return ['estado' => $estado, 'movimiento' => null, 'aviso' => $aviso];
    }
    $estado['ocupacion'] = $tipo === 'entra' ? $ocupacion + $n : $ocupacion - $n;
    $movimiento = [
        'hora' => date('H:i'),
        'camarero' => $nombre,
        'tipo' => $tipo,
        'personas' => $n,
        'ocupacion' => $estado['ocupacion'],
    ];
    array_unshift($estado['movimientos'], $movimiento);                 // el más reciente, el primero
    $estado['movimientos'] = array_slice($estado['movimientos'], 0, MAX_MOVIMIENTOS);
    guardarAbierto($fichero, $estado);
    cerrar($fichero);
    return ['estado' => $estado, 'movimiento' => $movimiento, 'aviso' => ''];
}
