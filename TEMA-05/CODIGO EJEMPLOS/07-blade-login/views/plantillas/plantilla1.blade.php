{{-- Plantilla común de las páginas privadas: usuario, botón "Salir" y las secciones de cada vista --}}
<!DOCTYPE html>
<html lang="es">
<head>
    @include('plantillas.cabeza')
    <title>@yield('titulo')</title>
</head>
<body style="background: #0277bd">
<div class="d-flex justify-content-end align-items-center gap-2 p-2 text-white">
    <i class="fa-solid fa-user fa-2x"></i>
    <span class="fs-5">{{ $usuario }}</span>
    <form action="cerrar.php" method="post"><button class="btn btn-danger">Salir</button></form>
</div>
<div class="container mt-3">
    <h3 class="text-center text-white my-3">@yield('encabezado')</h3>
    <nav class="mb-3">
        <a href="portada.php" class="btn btn-light btn-sm">Portada</a>
    </nav>
    @yield('contenido')
</div>
</body>
</html>
