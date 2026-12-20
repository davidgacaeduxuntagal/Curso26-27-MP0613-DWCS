<?php
/*
 * e3_2.php — Ejercicio resuelto: guardar en la sesión el instante de todas las visitas del usuario.
 *
 * - La primera vez se comprueban las credenciales HTTP con la base de datos y, si son correctas, se guarda el
 *   usuario en la sesión: en las visitas siguientes ya no hace falta consultar la base de datos.
 * - Se muestran las visitas ANTERIORES (o un mensaje de bienvenida) y después se apunta la actual.
 * - El botón "Limpiar registro" (POST) borra la lista y redirige (patrón PRG: F5 no reenvía el formulario).
 */
declare(strict_types=1);
require __DIR__ . '/../comun/conexion-proyecto.php';

// 1) Credenciales HTTP: si no se han enviado, se piden
$usuarioHttp = $_SERVER['PHP_AUTH_USER'] ?? null;
if ($usuarioHttp === null) {
    pedirCredenciales();
}

// 2) La sesión se inicia antes de cualquier salida
session_start();

// 3) Solo se consulta la base de datos si aún no hay usuario en la sesión (o si ha cambiado)
if (($_SESSION['usuario'] ?? null) !== $usuarioHttp) {
    if (!credencialesValidas($usuarioHttp, $_SERVER['PHP_AUTH_PW'] ?? '')) {
        pedirCredenciales();
    }
    session_regenerate_id(true);               // nuevo identificador al autenticarse (contra la fijación de sesión)
    $_SESSION = ['usuario' => $usuarioHttp, 'visitas' => []];
}

// 4) ¿Se ha pulsado "Limpiar registro"?
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['limpiar'])) {
    $_SESSION['visitas'] = [];
    $_SESSION['limpiado'] = true;              // para no apuntar como visita la página a la que redirigimos
    header('Location: e3_2.php');
    exit;                                      // ¡siempre exit después de Location!
}

// 5) Visitas anteriores y apuntar la actual
$anteriores = $_SESSION['visitas'];
if (!empty($_SESSION['limpiado'])) {
    unset($_SESSION['limpiado']);
} else {
    $_SESSION['visitas'][] = time();
}
$formato = new IntlDateFormatter('es_ES', IntlDateFormatter::FULL, IntlDateFormatter::MEDIUM, 'Europe/Madrid');
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <title>Ejemplo de sesiones</title>
</head>
<body class="bg-light">
<h4 class="mt-3 text-center fw-bold">Registro de visitas en la sesión</h4>
<div class="container mt-3">
    <div class="row">
        <div class="col-md-4 fw-bold">Nombre de usuario:</div>
        <div class="col-md-8"><?= e($_SESSION['usuario']) ?></div>
    </div>
    <?php if ($anteriores === []): ?>
        <p class="text-success fw-bold mt-3">Bienvenido, es tu primera visita.</p>
    <?php else: ?>
        <p class="text-success fw-bold mt-3">Tus visitas anteriores han sido:</p>
        <ul>
            <?php foreach ($anteriores as $instante): ?>
                <li><?= e($formato->format($instante)) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
    <form method="post">
        <button type="submit" name="limpiar" class="btn btn-warning">Limpiar registro</button>
    </form>
</div>
</body>
</html>
