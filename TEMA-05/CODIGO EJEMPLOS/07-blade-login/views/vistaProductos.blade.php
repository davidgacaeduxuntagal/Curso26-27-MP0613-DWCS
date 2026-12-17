@extends('plantillas.plantilla1')

@section('titulo', $titulo)

@section('encabezado')
    {{ $encabezado }}
@endsection

@section('contenido')
    <table class="table table-striped">
        <thead>
        <tr class="text-center">
            <th scope="col">Código</th>
            <th scope="col">Nombre</th>
            <th scope="col">Nombre corto</th>
            <th scope="col">Precio</th>
        </tr>
        </thead>
        <tbody>
        @forelse($productos as $item)
            <tr class="text-center">
                <th scope="row">{{ $item->id }}</th>
                <td>{{ $item->nombre }}</td>
                <td>{{ $item->nombre_corto }}</td>
                @if($item->pvp > 100)
                    <td class="text-danger">{{ number_format((float) $item->pvp, 2, ',', '.') }} €</td>
                @else
                    <td class="text-success">{{ number_format((float) $item->pvp, 2, ',', '.') }} €</td>
                @endif
            </tr>
        @empty
            <tr><td colspan="4">No hay productos.</td></tr>
        @endforelse
        </tbody>
    </table>
@endsection
