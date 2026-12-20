<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('titulo') · Objetos perdidos · IES de Rodeira</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
<!-- plantilla común: todas las vistas la heredan y rellenan sus secciones titulo y contenido -->
<!-- cabecera común (otra vista que se incluye aquí) -->
@include('plantillas.cabecera')
<main>
    <!-- título de la página (lo pone cada vista en su sección titulo) -->
    <h1>@yield('titulo')</h1>
    <!-- mensaje flash (lo añade la clase Plantillas a todas las vistas; sale una sola vez) -->
    @if ($mensaje)
        <p class="mensaje mensaje-{{ $mensaje['tipo'] }}">{{ $mensaje['texto'] }}</p>
    @endif
    <!-- contenido de cada vista -->
    @yield('contenido')
</main>
<footer class="no-imprimir">Conserjería del IES de Rodeira · Servicio de objetos perdidos</footer>
</body>
</html>
