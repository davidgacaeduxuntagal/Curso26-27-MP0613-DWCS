<?php
/*
 * >>> PASO 6 de 6 (ÚLTIMO): SOLUCIÓN COMPLETA <<<
 *
 * TAREA-05 MEDIA: Objetos perdidos de la conserjería del IES de Rodeira
 *  - Aplicación por capas: public/ (controladores: lo único que se abre desde el navegador), src/ (clases del
 *    namespace Perdidos\: modelo, repositorio con el SQL, sesión, etiquetas) y views/ (plantillas Blade).
 *  - public/index.php: listado de objetos con filtros por GET. Si todavía no hay objetos, lleva a la instalación.
 */
// tipos estrictos, arranque.php (autoload de Composer, configuración y sesión) y las clases que se usan
declare(strict_types=1);

require __DIR__ . '/../arranque.php';

use Perdidos\Conexion;
use Perdidos\ObjetoRepositorio;
use Perdidos\Plantillas;
use Perdidos\Objeto;

// el repositorio de objetos, con la conexión compartida
$repo = new ObjetoRepositorio(Conexion::pdo());

// si la tabla está vacía, a la instalación (datos de prueba)
if ($repo->contar() === 0) {
    irA('instalacion.php');
}

// filtros de la URL validados con listas blancas (lo que no está en la lista se ignora) y texto de búsqueda
$categoria = campo($_GET, 'categoria');
if (!in_array($categoria, Objeto::CATEGORIAS, true)) {
    $categoria = '';
}
$estado = campo($_GET, 'estado');
if (!in_array($estado, Objeto::ESTADOS, true)) {
    $estado = '';
}
$texto = mb_substr(campo($_GET, 'q'), 0, 50);

// pedir al repositorio los objetos que cumplen los filtros ('' = sin filtro = null)
$objetos = $repo->listar($categoria === '' ? null : $categoria, $estado === '' ? null : $estado, $texto);

// mostrar la vista del listado
(new Plantillas())->mostrar('listado', [
    'objetos'    => $objetos,
    'categorias' => Objeto::CATEGORIAS,
    'categoria'  => $categoria,
    'estado'     => $estado,
    'texto'      => $texto,
    'porEstado'  => $repo->contarPorEstado(),
]);
