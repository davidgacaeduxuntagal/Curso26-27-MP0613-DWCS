@extends('plantillas.plantilla1')
@section('titulo', $titulo)
@section('encabezado', $encabezado)
@section('contenido')
    @foreach($errores as $error)
        <div class="alert alert-danger py-1">{{ $error }}</div>
    @endforeach
    <form id="fjugador" method="post" action="crearJugador.php">
        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="n" class="form-label">Nombre</label>
                <input type="text" class="form-control" id="n" name="nombre" value="{{ $form['nombre'] }}" required>
            </div>
            <div class="col-md-6 mb-3">
                <label for="ap" class="form-label">Apellidos</label>
                <input type="text" class="form-control" id="ap" name="apellidos" value="{{ $form['apellidos'] }}" required>
            </div>
            <div class="col-md-4 mb-3">
                <label for="d" class="form-label">Dorsal (vacío = sin asignar)</label>
                <input type="number" class="form-control" id="d" name="dorsal" min="1" max="40" value="{{ $form['dorsal'] }}">
            </div>
            <div class="col-md-4 mb-3">
                <label for="p" class="form-label">Posición</label>
                <select class="form-select" name="posicion" id="p">
                    @foreach($posiciones as $pos)
                        <option @if($pos === $form['posicion']) selected @endif>{{ $pos }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4 mb-3">
                <label for="c" class="form-label">Código de barras</label>
                <input type="text" class="form-control" id="c" value="{{ $code ?? '' }}" placeholder="Pulsa «Generar código»" readonly>
            </div>
        </div>
        <button type="submit" class="btn btn-primary me-3" @if($code === null) disabled @endif>Crear</button>
        <a href="jugadores.php" class="btn btn-info me-3">Volver</a>
        {{-- formaction + GET: el botón envía lo escrito a generarCode.php para no perderlo --}}
        <button type="submit" formaction="generarCode.php" formmethod="get" formnovalidate class="btn btn-secondary">
            <i class="fa-solid fa-barcode"></i> Generar código
        </button>
    </form>
@endsection
