@extends('plantillas.base')

@section('titulo', 'Ficha del objeto')

@section('contenido')
    <!-- ficha del objeto con su etiqueta, o el error si el código no vale o no existe -->
    @if ($error !== '')
        <p class="mensaje mensaje-error">{{ $error }}</p>
    @else
        <div class="ficha">
            <div class="etiqueta">
                {{-- Aquí SÍ se pinta sin escapar (llaves con admiraciones): el SVG es HTML que genera nuestro
                     servidor (picqer) a partir de un código ya validado (13 cifras), no un texto que escribe el
                     usuario. Escapado (llaves dobles), el navegador mostraría el código fuente del SVG en vez
                     del dibujo. Nunca pintes sin escapar lo que venga del usuario o de la base de datos.
                     Ojo: BladeOne compila las llaves incluso dentro de un comentario como este. --}}
                {!! $svg !!}
                <p class="codigo">{{ $objeto->codigo }}</p>
                <p class="descripcion">{{ $objeto->descripcion }}</p>
            </div>
            <dl>
                <dt>Categoría</dt>
                <dd>{{ $objeto->categoria }}</dd>
                <dt>Lugar</dt>
                <dd>{{ $objeto->lugar }}</dd>
                <dt>Encontrado el</dt>
                <dd>{{ $objeto->fechaHallazgo->format('d/m/Y') }}</dd>
                <dt>Estado</dt>
                @if ($objeto->estaDevuelto())
                    <dd><span class="estado estado-devuelto">Devuelto</span>
                        a {{ $objeto->devueltoA }} el {{ $objeto->fechaDevolucion->format('d/m/Y') }}</dd>
                @else
                    <dd><span class="estado estado-custodia">En custodia</span> en la conserjería</dd>
                @endif
            </dl>
        </div>

        <!-- entregar el objeto: formulario POST para los conserjes; para los demás, cómo hacerlo -->
        @if (!$objeto->estaDevuelto())
            @if ($conserje)
                <form method="post" action="devolver.php" class="formulario no-imprimir">
                    <input type="hidden" name="token" value="{{ $token }}">
                    <input type="hidden" name="codigo" value="{{ $objeto->codigo }}">
                    <label for="persona">Nombre de quien lo recoge</label>
                    <input id="persona" name="persona" maxlength="80" required>
                    <button>Entregar el objeto</button>
                </form>
            @else
                <p class="nota no-imprimir">Para entregar el objeto a su dueño, <a href="login.php">inicia sesión</a> como conserje.</p>
            @endif
        @endif
    @endif
    <p class="pie no-imprimir"><a href="index.php">Volver al listado</a></p>
@endsection
