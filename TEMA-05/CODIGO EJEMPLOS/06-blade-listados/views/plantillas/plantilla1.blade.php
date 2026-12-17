{{-- Plantilla común: el esqueleto HTML que comparten todas las páginas.
     Cada vista rellena las secciones titulo, encabezado y contenido. --}}
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <title>@yield('titulo')</title>
</head>
<body style="background: #0277bd">
<div class="container mt-3">
    <h3 class="text-center text-white my-3">@yield('encabezado')</h3>
    <nav class="mb-3">
        <a href="productos.php" class="btn btn-light btn-sm">Productos</a>
        <a href="familias.php" class="btn btn-light btn-sm">Familias</a>
    </nav>
    @yield('contenido')
</div>
</body>
</html>
