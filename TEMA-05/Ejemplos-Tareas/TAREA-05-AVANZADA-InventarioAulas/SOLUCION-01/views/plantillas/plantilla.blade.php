<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('titulo') - Inventario IES de Rodeira</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style>
        @media print { .no-imprimir { display: none !important; } }
    </style>
</head>
<body class="bg-light">
<!-- plantilla común: barra de navegación, título, mensaje flash y el contenido de cada vista -->
<nav class="navbar navbar-dark bg-primary no-imprimir">
    <div class="container">
        <a class="navbar-brand" href="equipos.php"><i class="fa-solid fa-boxes-stacked"></i> Inventario IES de Rodeira</a>
        <!-- botón de la barra para dar de alta un equipo -->
        <a class="btn btn-light btn-sm" href="fcrear.php"><i class="fa-solid fa-plus"></i> Nuevo equipo</a>
    </div>
</nav>
<main class="container py-4">
    <h1 class="h3 mb-3">@yield('titulo')</h1>
    <!-- mensaje flash (lo añade la clase Vista a todas las vistas) -->
    @if ($mensaje)
        <div class="alert alert-{{ $mensaje['tipo'] }} no-imprimir">{{ $mensaje['texto'] }}</div>
    @endif
    <!-- aquí va el contenido de cada vista -->
    @yield('contenido')
</main>
</body>
</html>
