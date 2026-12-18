<?php
/*
 * ej5_3_subir.php — Ejercicio resuelto: subir un documento PDF a la carpeta "documentos" del servidor
 * ENLACE: https://www.php.net/manual/es/features.file-upload.post-method.php
 * ENLACE: https://www.php.net/manual/es/features.file-upload.errors.php
 * ENLACE: https://www.php.net/manual/es/function.move-uploaded-file.php
 *
 * ENUNCIADO EJEMPLO: formulario con un input de tipo file para subir un PDF de 50 000 bytes como máximo.
 * Se comprueban los errores de la subida, el tamaño y el tipo REAL del fichero (no el que dice el navegador).
 * Prueba a cambiar el valor de MAX_FILE_SIZE para ver los errores.
 */
declare(strict_types=1);

const TAMANO_MAXIMO = 50000;                       // bytes
const CARPETA = __DIR__ . '/documentos';

// Mensaje para cada código de error de $_FILES['...']['error'] (constantes UPLOAD_ERR_*)
function mensajeError(int $codigo): string
{
    return match ($codigo) {
        UPLOAD_ERR_INI_SIZE   => 'El fichero excede la directiva upload_max_filesize de php.ini.',
        UPLOAD_ERR_FORM_SIZE  => 'El fichero excede el tamaño MAX_FILE_SIZE indicado en el formulario.',
        UPLOAD_ERR_PARTIAL    => 'El fichero solo se subió parcialmente.',
        UPLOAD_ERR_NO_FILE    => 'No se subió ningún fichero.',
        UPLOAD_ERR_NO_TMP_DIR => 'Falta la carpeta temporal.',
        UPLOAD_ERR_CANT_WRITE => 'No se pudo escribir el fichero en el disco.',
        UPLOAD_ERR_EXTENSION  => 'Una extensión de PHP detuvo la subida.',
        default               => 'Error desconocido.',
    };
}

// Comprueba el tipo MIME mirando el contenido del fichero (extensión fileinfo)
function esPdf(string $ruta): bool
{
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    return $finfo->file($ruta) === 'application/pdf';
}

$mensaje = null;
if (isset($_POST['enviar'])) {
    $fichero = $_FILES['documento'] ?? null;
    if ($fichero === null || is_array($fichero['error'])) {
        $mensaje = 'Petición no válida.';
    } elseif ($fichero['error'] !== UPLOAD_ERR_OK) {
        $mensaje = 'Ha habido un error: ' . mensajeError($fichero['error']);
    } elseif ($fichero['size'] > TAMANO_MAXIMO) {          // MAX_FILE_SIZE lo puede cambiar el usuario
        $mensaje = 'Error: el fichero ocupa más de ' . TAMANO_MAXIMO . ' bytes.';
    } elseif (!is_uploaded_file($fichero['tmp_name']) || !esPdf($fichero['tmp_name'])) {
        $mensaje = 'Error: el tipo del archivo no es PDF.';
    } else {
        // Nunca uses el nombre original tal cual: puede traer rutas (../) o sobrescribir otro fichero
        $base = pathinfo($fichero['name'], PATHINFO_FILENAME);
        $base = preg_replace('/[^A-Za-z0-9_-]/', '_', $base) ?: 'documento';
        $destino = CARPETA . '/' . $base . '_' . date('Ymd_His') . '.pdf';
        if (!is_dir(CARPETA)) {
            mkdir(CARPETA, 0775, true);
        }
        if (move_uploaded_file($fichero['tmp_name'], $destino)) {
            $mensaje = 'Archivo subido correctamente como ' . basename($destino);
        } else {
            $mensaje = 'Error: no se pudo guardar el fichero (¿tiene el servidor web permiso de escritura?).';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Subida de un fichero</title>
</head>
<body style="background-color: #1565c0; color: #ffffff">
<?php if ($mensaje !== null): ?>
    <p><?= htmlspecialchars($mensaje) ?></p>
    <p><a href="<?= htmlspecialchars($_SERVER['PHP_SELF']) ?>" style="color: #fff">Subir otro fichero</a></p>
<?php else: ?>
    <h3 style="text-align: center">Subida de un fichero</h3>
    <fieldset style="width: 40%; margin: auto">
        <!-- Sin enctype="multipart/form-data" el fichero no se envía -->
        <form name="fichero" action="<?= htmlspecialchars($_SERVER['PHP_SELF']) ?>" enctype="multipart/form-data" method="post">
            <!-- Tamaño máximo en bytes: va ANTES del input file. Es solo una ayuda: hay que comprobarlo en PHP -->
            <input type="hidden" name="MAX_FILE_SIZE" value="<?= TAMANO_MAXIMO ?>">
            <label for="documento" style="font-weight: bold">Elige el fichero:</label>
            <input type="file" id="documento" name="documento" accept="application/pdf,.pdf">
            <br><br>
            <button type="submit" name="enviar" value="Subir">Enviar</button>
            <button type="reset">Limpiar</button>
        </form>
    </fieldset>
<?php endif; ?>
</body>
</html>
