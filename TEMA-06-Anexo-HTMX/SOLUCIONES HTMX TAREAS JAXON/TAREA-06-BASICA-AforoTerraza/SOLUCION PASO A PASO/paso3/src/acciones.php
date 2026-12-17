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

// TODO: función validarCamarero(mixed $camarero): ?string -> el nombre si es uno de CAMAREROS; si no, null

// TODO: función validarPersonas(mixed $personas): ?int -> un entero de 1 a MAX_GRUPO; si no, null

// TODO: función moverGrupo(string $tipo, mixed $camarero, mixed $personas): array -> entra ('entra') o sale ('sale') un grupo
