<!-- la vista de una sala: su nombre, su descripción, lo que lleva el jugador y un botón por cada evento que admite el estado -->
@extends('plantilla')

@section('titulo', $sala[0])

@section('contenido')
    <p class="descripcion">{{ $sala[1] }}</p>
    <form method="post" action="index.php" class="acciones">
        @foreach ($botones as $evento => $texto)
            <button name="evento" value="{{ $evento }}">{{ $texto }}</button>
        @endforeach
    </form>
    <p class="inventario">{{ $partida->jugador }}, llevas: {{ implode(', ', $partida->objetos()) ?: 'nada' }}.</p>
@endsection
