@extends('plantillas.base')

@section('titulo', 'Registrar un objeto encontrado')

@section('contenido')
    <!-- formulario de alta: pegajoso (valores) y con el error de cada campo debajo -->
    <form method="post" action="alta.php" class="formulario" novalidate>
        <input type="hidden" name="token" value="{{ $token }}">

        <label for="descripcion">Descripción</label>
        <input id="descripcion" name="descripcion" maxlength="100" value="{{ $valores['descripcion'] }}">
        @isset($errores['descripcion'])
            <span class="error">{{ $errores['descripcion'] }}</span>
        @endisset

        <label for="categoria">Categoría</label>
        <select id="categoria" name="categoria">
            <option value="">Elige una categoría</option>
            @foreach ($categorias as $c)
                <option value="{{ $c }}" @if ($c === $valores['categoria']) selected @endif>{{ $c }}</option>
            @endforeach
        </select>
        @isset($errores['categoria'])
            <span class="error">{{ $errores['categoria'] }}</span>
        @endisset

        <label for="lugar">Lugar donde se encontró</label>
        <input id="lugar" name="lugar" maxlength="60" value="{{ $valores['lugar'] }}">
        @isset($errores['lugar'])
            <span class="error">{{ $errores['lugar'] }}</span>
        @endisset

        <label for="fecha_hallazgo">Fecha del hallazgo</label>
        <input type="date" id="fecha_hallazgo" name="fecha_hallazgo" value="{{ $valores['fecha_hallazgo'] }}">
        @isset($errores['fecha_hallazgo'])
            <span class="error">{{ $errores['fecha_hallazgo'] }}</span>
        @endisset

        <p class="nota">El código de la etiqueta (EAN-13) lo genera la aplicación al guardar.</p>
        <button>Registrar el objeto</button>
    </form>
@endsection
