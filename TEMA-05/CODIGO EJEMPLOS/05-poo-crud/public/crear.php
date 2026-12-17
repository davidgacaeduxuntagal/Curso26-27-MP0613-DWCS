<?php
/* crear.php — Alta de un producto (solo usuarios validados). Lógica antes del HTML, errores y datos del
   formulario en la sesión (formulario pegajoso) y PRG. */
declare(strict_types=1);
require __DIR__ . '/../comun.php';
require __DIR__ . '/../formulario-producto.php';

if (usuarioActual() === null) {
    redirigir('login.php');
}
$producto = new Producto();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    comprobarCsrf();
    $d = datosFormulario();
    $errores = erroresProducto($d, $producto);
    if ($errores !== []) {
        $_SESSION['errores'] = $errores;
        $_SESSION['form'] = $d;                      // para volver a rellenar el formulario
        redirigir('crear.php');
    }
    rellenarProducto($producto, $d);
    $id = $producto->create();
    flash("Producto $id creado correctamente");
    redirigir('listado.php');
}

$errores = $_SESSION['errores'] ?? [];
$d = $_SESSION['form'] ?? ['nombre' => '', 'nombre_corto' => '', 'pvp' => '', 'familia' => '', 'descripcion' => ''];
unset($_SESSION['errores'], $_SESSION['form']);
$familias = (new Familia())->recuperarFamilias();
$titulo = 'Crear producto';
$boton = 'Crear';
require __DIR__ . '/../vista-formulario.php';
