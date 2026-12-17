@extends('plantillas.plantilla1')
@section('titulo', $titulo)
@section('encabezado', $encabezado)
@section('contenido')
    @isset($mensaje)
        <div class="alert alert-success">{{ $mensaje }}</div>
    @endisset
    <a href="fcrear.php" class="btn btn-success my-2"><i class="fa-solid fa-plus"></i> Nuevo jugador</a>
    <table class="table table-striped table-dark align-middle">
        <thead>
        <tr class="text-center">
            <th scope="col">Nombre completo</th><th scope="col">Posición</th><th scope="col">Dorsal</th><th scope="col">Código de barras</th>
        </tr>
        </thead>
        <tbody>
        @foreach($jugadores as $item)
            <tr class="text-center">
                <th scope="row">{{ $item->apellidos }}, {{ $item->nombre }}</th>
                <td>{{ $item->posicion }}</td>
                <td>{{ $item->dorsal ?? 'Sin asignar' }}</td>
                {{-- el SVG lo ha generado la librería (no viene del usuario): por eso se puede mostrar sin escapar --}}
                <td>{!! $item->svg !!}<br><small>{{ $item->barcode }}</small></td>
            </tr>
        @endforeach
        </tbody>
    </table>
@endsection
