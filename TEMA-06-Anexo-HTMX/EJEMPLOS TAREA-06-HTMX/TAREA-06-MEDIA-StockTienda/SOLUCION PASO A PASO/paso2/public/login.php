<?php
/*
 * >>> PASO 2 de 6: sin htmx: clases Conexion, Usuario, Sesion y Stock, login clásico con PRG, logout por POST y el panel que pinta la tabla de stock con un formulario GET <<<
 *
 * TAREA-06 MEDIA: Stock de la tienda con htmx
 *  public/login.php: el formulario de entrada. Sin JavaScript es un formulario normal (POST + PRG). Con htmx, el
 *  mismo formulario se envía con hx-post: si falla, la respuesta es SOLO el formulario con el error (se cambia en
 *  su sitio, sin recargar); si es correcto, la cabecera HX-Redirect hace que el navegador vaya al panel.
 */
// arranque: configuración, clases y sesión
require __DIR__ . '/../arranque.php';

// si ya ha entrado, al panel
if (Sesion::usuario() !== null) {
    // TODO: si lo pide htmx (otra pestaña con el login abierto), HX-Redirect: un Location lo seguiría el XHR
    header('Location: panel.php');
    exit;
}

// el aviso que llega en la URL (?aviso=salida): solo los de esta lista, nunca se escribe lo que llega
$avisos = [
    'salida' => 'Has cerrado la sesión. ¡Hasta pronto!',
];
$clave = $_GET['aviso'] ?? '';
$aviso = is_string($clave) ? ($avisos[$clave] ?? '') : '';

// formulario enviado: buscar el usuario y comprobar la contraseña con password_verify (el mismo mensaje si falla cualquiera de los dos)
$usuario = '';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = is_string($_POST['usuario'] ?? null) ? trim($_POST['usuario']) : '';
    $contrasena = is_string($_POST['clave'] ?? null) ? $_POST['clave'] : '';
    $encontrado = $usuario === '' ? null : Usuario::buscarPorNombre($usuario);
    if ($encontrado !== null && $encontrado->claveCorrecta($contrasena)) {
        Sesion::entrar($encontrado);
        // TODO: con htmx, un Location no sirve (el XHR seguiría la redirección y metería el panel dentro del formulario): HX-Redirect
        header('Location: panel.php');         // PRG: después de un POST correcto, redirección con GET
        exit;
    }
    $error = 'Usuario o contraseña incorrectos.';
}

// TODO: petición de htmx: solo el formulario (con el error y el usuario escrito), que sustituye al que hay en la página
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Entrar · Stock de la tienda</title>
    <link rel="stylesheet" href="estilos.css">
    <!-- TODO: cargar htmx desde la copia local de js/ (sin CDN) -->
</head>

<body>
<main class="caja">
    <h1>Stock de la tienda</h1>
    <!-- el aviso de la URL (has cerrado la sesión...) -->
    <?php if ($aviso !== ''): ?>
        <p class="ok" role="status"><?= e($aviso) ?></p>
    <?php endif; ?>
    <!-- el formulario (pegajoso: con el error y el usuario escrito si ha fallado) -->
    <?= htmlFormLogin($usuario, $error) ?>
</main>
</body>

</html>
