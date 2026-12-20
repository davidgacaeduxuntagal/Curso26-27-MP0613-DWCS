<!-- la vista hereda de la plantilla común -->
@extends('plantillas.plantilla')

@section('titulo', $titulo)

@section('contenido')
    <!-- filtro por aula (formulario GET con el número de equipos de cada aula) -->
    <form method="get" class="row g-2 align-items-center mb-3 no-imprimir">
        <div class="col-auto">
            <label for="aula" class="col-form-label"><i class="fa-solid fa-door-open"></i> Aula</label>
        </div>
        <div class="col-auto">
            <select id="aula" name="aula" class="form-select">
                <option value="">Todas</option>
                @foreach ($aulas as $a)
                    <option value="{{ $a }}" @if ($a === $aula) selected @endif>{{ $a }} ({{ $porAula[$a] ?? 0 }})</option>
                @endforeach
            </select>
        </div>
        <div class="col-auto">
            <button class="btn btn-outline-primary"><i class="fa-solid fa-filter"></i> Filtrar</button>
        </div>
        <!-- enlace a las etiquetas del aula elegida -->
        @if ($aula !== '')
            <div class="col-auto">
                <a class="btn btn-outline-dark" href="etiquetas.php?aula={{ urlencode($aula) }}"><i class="fa-solid fa-print"></i> Etiquetas de {{ $aula }}</a>
            </div>
        @endif
    </form>

    <!-- cuántos equipos se muestran -->
    <p class="text-muted">{{ count($equipos) }} equipos @if ($aula !== '') en el aula {{ $aula }} @endif</p>

    <!-- tabla de equipos (forelse: si no hay ninguno, un aviso) -->
    <table class="table table-striped align-middle bg-white">
        <thead class="table-primary">
        <tr>
            <th>Código</th><th>Tipo</th><th>Marca y modelo</th><th>Aula</th><th>Alta</th><th>Número de serie</th>
            <!-- columna del código de barras -->
            <th>Código de barras</th>
            <!-- columna del botón de baja -->
            <th></th>
        </tr>
        </thead>
        <tbody>
        @forelse ($equipos as $e)
            <tr>
                <td><code>{{ $e->codigo }}</code></td>
                <td>{{ $e->tipo }}</td>
                <td>{{ $e->marca }} {{ $e->modelo }}</td>
                <td>{{ $e->aula }}</td>
                <td>{{ date('d/m/Y', strtotime($e->fecha_alta)) }}</td>
                <!-- si no tiene número de serie (NULL), "Sin número de serie" -->
                @if ($e->numero_serie === null)
                    <td class="text-muted fst-italic">Sin número de serie</td>
                @else
                    <td>{{ $e->numero_serie }}</td>
                @endif
                <!-- el código de barras en SVG (con llaves y admiraciones, para que Blade no lo escape) -->
                <td>{!! $barras->svg($e->codigo) !!}</td>
                <!-- botón para dar de baja (POST con confirmación) -->
                <td>
                    <form method="post" action="borrar.php" onsubmit="return confirm('¿Dar de baja el equipo {{ $e->codigo }}?')">
                        <input type="hidden" name="id" value="{{ $e->id }}">
                        <button class="btn btn-sm btn-outline-danger" title="Dar de baja"><i class="fa-solid fa-trash"></i></button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="8" class="text-center">Todavía no hay equipos. <a href="instalacion.php">Crear datos de prueba</a></td></tr>
        @endforelse
        </tbody>
    </table>

    <!-- botón para volver a crear los datos de prueba (borra todo: pide confirmación) -->
    <form method="post" action="crearDatos.php" class="no-imprimir"
          onsubmit="return confirm('Se borrarán todos los equipos y se crearán otros nuevos. ¿Seguro?')">
        <button class="btn btn-sm btn-outline-secondary"><i class="fa-solid fa-rotate"></i> Volver a crear los datos de prueba</button>
    </form>
@endsection
