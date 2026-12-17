<?php
/*
 * formulario-producto.php — Lo que comparten crear.php y update.php: recoger y validar los datos del formulario.
 */
declare(strict_types=1);

/** Lee los campos del formulario (sin avisos si falta alguno) y los normaliza. */
function datosFormulario(): array
{
    $texto = fn(string $campo): string => is_string($_POST[$campo] ?? null) ? trim($_POST[$campo]) : '';
    return [
        'nombre' => ucwords($texto('nombre')),                 // primera letra de cada palabra en mayúscula
        'nombre_corto' => strtoupper($texto('nombrec')),       // nombre corto en mayúsculas
        'pvp' => str_replace(',', '.', $texto('pvp')),
        'familia' => $texto('familia'),
        'descripcion' => $texto('descripcion'),
    ];
}

/** Lista de errores (vacía si todo es correcto). $producto sirve para comprobar el nombre corto. */
function erroresProducto(array $d, Producto $producto): array
{
    $errores = [];
    if ($d['nombre'] === '' || $d['nombre_corto'] === '') {
        $errores[] = 'Ni el nombre ni el nombre corto pueden estar en blanco.';
    } elseif ($producto->existeNombreCorto($d['nombre_corto'])) {
        $errores[] = 'Ya existe un producto con ese nombre corto.';
    }
    if (filter_var($d['pvp'], FILTER_VALIDATE_FLOAT, ['options' => ['min_range' => 0]]) === false) {
        $errores[] = 'El precio debe ser un número mayor o igual que 0.';
    }
    if (!(new Familia())->existe($d['familia'])) {
        $errores[] = 'La familia elegida no existe.';
    }
    return $errores;
}

/** Copia los datos validados en el objeto Producto. */
function rellenarProducto(Producto $producto, array $d): void
{
    $producto->setNombre($d['nombre']);
    $producto->setNombre_corto($d['nombre_corto']);
    $producto->setPvp((float) $d['pvp']);
    $producto->setFamilia($d['familia']);
    $producto->setDescripcion($d['descripcion'] === '' ? null : $d['descripcion']);
}
