<?php
/*
 * 09-jaxon-login-tienda/public/login.php
 * Login de la tienda con Jaxon: el formulario no se envía; JavaScript (validar.js) llama a la función PHP vUsuario()
 * de defs.php, que comprueba las credenciales en la tabla usuarios (password_verify), guarda el usuario en la
 * sesión y responde llamando a validado() (que abre listado.php) o a noValidado().
 *
 * Necesita la base de datos "proyecto" (scripts de ../../datos). Usuarios: admin / secreto y gestor / pass.
 * Cómo probarlo: en la carpeta CODIGO EJEMPLOS, php -S localhost:8000
 * y abre http://localhost:8000/09-jaxon-login-tienda/public/login.php
 * F12 > Red: la petición de Jaxon va a ajax.php (no a login.php).
 */
declare(strict_types=1);

$jaxon = require __DIR__ . '/../defs.php';

// Con la sesión ya iniciada, no tiene sentido volver a identificarse
if (isset($_SESSION['usu'])) {
    header('Location: listado.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
          integrity="sha384-nRgPTkuX86pH8yjPJUAFuASXQSSl2/bBUiNV47vSYpKFxHJhbcrGnmlYpYJMeD7a" crossorigin="anonymous">
    <title>Login con Jaxon</title>
    <script src="validar.js"></script>
</head>
<body style="background:#00bfa5;">
<div class="container mt-5 d-flex justify-content-center">
    <div class="card" style="width: 24rem;">
        <div class="card-header"><h3><i class="fa-solid fa-right-to-bracket me-1"></i>Iniciar sesión</h3></div>
        <div class="card-body">
            <form name="miForm" id="miForm" onsubmit="return envForm();">
                <div class="input-group mt-2">
                    <span class="input-group-text"><i class="fa-solid fa-user"></i></span>
                    <input type="text" class="form-control" placeholder="usuario" id="usu" name="usu" autocomplete="username">
                </div>
                <div class="input-group mt-3">
                    <span class="input-group-text"><i class="fa-solid fa-key"></i></span>
                    <input type="password" class="form-control" placeholder="contraseña" id="pass" name="pass"
                           autocomplete="current-password">
                </div>
                <input type="submit" value="Entrar" class="btn btn-info float-end mt-3" name="enviar" id="enviar">
            </form>
        </div>
    </div>
</div>
<?php
echo $jaxon->getCss(), "\n", $jaxon->getJs(), "\n", $jaxon->getScript(), "\n";
?>
</body>
</html>
