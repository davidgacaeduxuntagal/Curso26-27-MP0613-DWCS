<!-- la vista hereda de la plantilla común -->
@extends('plantillas.plantilla')

@section('titulo', $titulo)

@section('contenido')
    <form method="post" action="crearEquipo.php" class="card card-body" novalidate>
        <p class="text-muted"><i class="fa-solid fa-barcode"></i> El código del inventario se genera automáticamente al guardar.</p>
        <!-- tipo y aula: select pegajosos con su error -->
        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="tipo" class="form-label">Tipo</label>
                <select id="tipo" name="tipo" class="form-select @if (isset($errores['tipo'])) is-invalid @endif">
                    @foreach ($tipos as $t)
                        <option @if ($t === $viejos['tipo']) selected @endif>{{ $t }}</option>
                    @endforeach
                </select>
                @if (isset($errores['tipo']))<div class="invalid-feedback">{{ $errores['tipo'] }}</div>@endif
            </div>
            <div class="col-md-6 mb-3">
                <label for="aula" class="form-label">Aula</label>
                <select id="aula" name="aula" class="form-select @if (isset($errores['aula'])) is-invalid @endif">
                    <option value="">Elige un aula</option>
                    @foreach ($aulas as $a)
                        <option @if ($a === $viejos['aula']) selected @endif>{{ $a }}</option>
                    @endforeach
                </select>
                @if (isset($errores['aula']))<div class="invalid-feedback">{{ $errores['aula'] }}</div>@endif
            </div>
        </div>
        <!-- campos de texto pegajosos con su error: marca, modelo, fecha de alta y número de serie -->
        @php
            $campos = [
                'marca'        => ['Marca', 'text'],
                'modelo'       => ['Modelo', 'text'],
                'fecha_alta'   => ['Fecha de alta', 'date'],
                'numero_serie' => ['Número de serie (opcional)', 'text'],
            ];
        @endphp
        <div class="row">
            @foreach ($campos as $campo => $c)
                <div class="col-md-6 mb-3">
                    <label for="{{ $campo }}" class="form-label">{{ $c[0] }}</label>
                    <input type="{{ $c[1] }}" id="{{ $campo }}" name="{{ $campo }}" value="{{ $viejos[$campo] }}"
                           class="form-control @if (isset($errores[$campo])) is-invalid @endif">
                    @if (isset($errores[$campo]))<div class="invalid-feedback">{{ $errores[$campo] }}</div>@endif
                </div>
            @endforeach
        </div>
        <div>
            <button class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> Guardar</button>
            <a href="equipos.php" class="btn btn-outline-secondary">Volver</a>
        </div>
    </form>
@endsection
