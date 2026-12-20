<!-- hoja de etiquetas: una tarjeta por equipo con su código de barras -->
@extends('plantillas.plantilla')

@section('titulo', $titulo)

@section('contenido')
    <p class="no-imprimir">
        <a href="equipos.php?aula={{ urlencode($aula) }}" class="btn btn-outline-secondary"><i class="fa-solid fa-arrow-left"></i> Volver</a>
        <span class="text-muted ms-2">Imprime esta página (Ctrl+P): los botones y el menú no salen en el papel.</span>
    </p>
    <div class="row row-cols-2 row-cols-md-3 g-3">
        @forelse ($equipos as $e)
            <div class="col">
                <div class="border rounded bg-white p-2 text-center">
                    <div class="small fw-bold">IES de Rodeira - {{ $e->aula }}</div>
                    <div class="small">{{ $e->tipo }} {{ $e->marca }} {{ $e->modelo }}</div>
                    {!! $barras->svg($e->codigo) !!}
                </div>
            </div>
        @empty
            <p>No hay equipos en el aula {{ $aula }}.</p>
        @endforelse
    </div>
@endsection
