<!-- la plantilla común: cabecera, título, el mensaje de la última transición y el contenido de cada vista -->
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('titulo') · Escape del instituto</title>
    <link rel="stylesheet" href="estilos.css">
</head>

<body>
    <main>
        <h1>🚪 @yield('titulo')</h1>
        @if ($mensaje !== '')
            <p class="mensaje">{{ $mensaje }}</p>
        @endif
        @yield('contenido')
    </main>
</body>

</html>
