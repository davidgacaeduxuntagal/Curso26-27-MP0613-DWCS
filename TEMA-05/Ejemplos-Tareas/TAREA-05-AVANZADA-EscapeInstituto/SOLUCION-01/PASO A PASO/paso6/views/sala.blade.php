<!-- la vista de una sala: su nombre, su descripción, lo que lleva el jugador y un botón por cada evento que admite el estado -->
@extends('plantilla')

@section('titulo', $sala[0])

@section('contenido')
    <p class="descripcion">{{ $sala[1] }}</p>
    <form method="post" action="index.php" class="acciones">
        @foreach ($botones as $evento => $texto)
            @if ($evento === $teclear)
                <label>Código de la alarma <input name="codigo" maxlength="4" inputmode="numeric"></label>
            @endif
            <button name="evento" value="{{ $evento }}">{{ $texto }}</button>
        @endforeach
    </form>
    <p class="inventario">{{ $partida->jugador }}, llevas: {{ implode(', ', $partida->objetos()) ?: 'nada' }}.</p>
    <p class="inventario">Movimientos: {{ $partida->pasos }} de {{ $maxPasos }}.</p>
@endsection
