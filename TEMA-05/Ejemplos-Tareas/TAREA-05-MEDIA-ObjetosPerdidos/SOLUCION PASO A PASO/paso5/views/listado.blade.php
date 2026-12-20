@extends('plantillas.base')

@section('titulo', 'Objetos encontrados')

@section('contenido')
    <!-- TODO: estadísticas: objetos en custodia y devueltos (el separador no sale después del último) -->

    <!-- TODO: filtros (formulario GET): categoría, estado y texto, con lo elegido marcado -->

    <!-- cuántos objetos se muestran -->
    <p class="total">{{ count($objetos) }} {{ count($objetos) === 1 ? 'objeto' : 'objetos' }}</p>

    <!-- tabla de objetos (forelse: si no hay ninguno, la fila del bloque empty) -->
    <table>
        <thead>
        <tr><th>Código</th><th>Descripción</th><th>Categoría</th><th>Lugar</th><th>Encontrado</th><th>Estado</th></tr>
        </thead>
        <tbody>
        @forelse ($objetos as $objeto)
            <tr>
                <!-- el código enlaza con la ficha del objeto (y su etiqueta) -->
                <td><a href="detalle.php?codigo={{ $objeto->codigo }}"><code>{{ $objeto->codigo }}</code></a></td>
                <td>{{ $objeto->descripcion }}</td>
                <td>{{ $objeto->categoria }}</td>
                <td>{{ $objeto->lugar }}</td>
                <td>{{ $objeto->fechaHallazgo->format('d/m/Y') }}</td>
                @if ($objeto->estaDevuelto())
                    <td><span class="estado estado-devuelto">Devuelto</span></td>
                @else
                    <td><span class="estado estado-custodia">En custodia</span></td>
                @endif
            </tr>
        @empty
            <tr><td colspan="6" class="vacio">No hay ningún objeto que mostrar.</td></tr>
        @endforelse
        </tbody>
    </table>

    <!-- solo los conserjes pueden volver a crear los datos de prueba -->
    @if ($conserje)
        <p class="pie no-imprimir"><a href="instalacion.php">Volver a crear los datos de prueba</a></p>
    @endif
@endsection
