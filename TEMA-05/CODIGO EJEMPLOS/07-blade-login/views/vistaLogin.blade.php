{{-- La página de login no usa la plantilla común: no hay usuario ni botón "Salir" --}}
<!DOCTYPE html>
<html lang="es">
<head>
    @include('plantillas.cabeza')
    <title>Login</title>
</head>
<body class="bg-secondary-subtle">
<div class="container mt-5">
    <div class="d-flex justify-content-center">
        <div class="card" style="width: 24rem">
            <div class="card-header"><h3>Login</h3></div>
            <div class="card-body">
                <form method="post" action="validar.php">
                    <div class="input-group mb-3">
                        <span class="input-group-text"><i class="fa-solid fa-user"></i></span>
                        <input type="text" class="form-control" placeholder="usuario" name="usuario" required>
                    </div>
                    <div class="input-group mb-3">
                        <span class="input-group-text"><i class="fa-solid fa-key"></i></span>
                        <input type="password" class="form-control" placeholder="contraseña" name="pass" required>
                    </div>
                    <button type="submit" name="login" class="btn btn-success float-end">Login</button>
                </form>
            </div>
        </div>
    </div>
    @isset($error)
        <div class="alert alert-danger mt-3">{{ $error }}</div>
    @endisset
</div>
</body>
</html>
