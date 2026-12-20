<!-- la vista de los dos finales: si ha salido o le han pillado, en cuántos movimientos, y el botón para jugar otra vez -->
@extends('plantilla')

@section('titulo', $libre ? 'Has escapado' : 'Te han pillado')

@section('contenido')
    @if ($libre)
        <p class="final bien">{{ $partida->jugador }}, has salido del instituto en {{ $partida->pasos }} movimientos.</p>
    @else
        <p class="final mal">{{ $partida->jugador }}, mañana tendrás que dar explicaciones en jefatura. Has hecho {{ $partida->pasos }} movimientos.</p>
    @endif
    <form method="post" action="index.php" class="acciones">
        @foreach ($botones as $evento => $texto)
            <button name="evento" value="{{ $evento }}">{{ $texto }}</button>
        @endforeach
    </form>
@endsection
