<?php
/*
 * public/detalle.php?codigo=8412345678905: ficha de un objeto con la etiqueta (código de barras EAN-13) para
 * imprimirla y pegarla en la bolsa donde se guarda. El código de la URL se valida antes de buscarlo.
 */
// tipos estrictos, arranque.php (autoload de Composer, configuración y sesión) y las clases que se usan
declare(strict_types=1);

require __DIR__ . '/../arranque.php';

use Perdidos\Conexion;
use Perdidos\Etiqueta;
use Perdidos\ObjetoRepositorio;
use Perdidos\Plantillas;

// leer el código de la URL y validarlo: 13 cifras con el dígito de control correcto
$codigo = campo($_GET, 'codigo');
$objeto = null;
$error = '';
if (preg_match('/^[0-9]{13}$/', $codigo) !== 1) {
    http_response_code(400);
    $error = 'El código de un objeto tiene 13 cifras.';
} elseif (!Etiqueta::esValido($codigo)) {
    http_response_code(400);
    $error = "El código $codigo no es un EAN-13 válido: su dígito de control debería ser "
        . Etiqueta::digitoControl(substr($codigo, 0, 12)) . '.';
}

// buscarlo en la base de datos (404 si no existe)
if ($error === '') {
    $objeto = (new ObjetoRepositorio(Conexion::pdo()))->buscarPorCodigo($codigo);
    if ($objeto === null) {
        http_response_code(404);
        $error = "No hay ningún objeto con el código $codigo.";
    }
}

// mostrar la ficha con la etiqueta (el SVG solo si se ha encontrado el objeto)
(new Plantillas())->mostrar('detalle', [
    'objeto' => $objeto,
    'error'  => $error,
    'svg'    => $objeto === null ? '' : Etiqueta::svg($objeto->codigo),
]);
