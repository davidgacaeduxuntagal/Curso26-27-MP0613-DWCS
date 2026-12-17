@extends('plantillas.base')

@section('titulo', 'Datos de prueba')

@section('contenido')
    <!-- aviso: la tabla está vacía o cuántos objetos se van a borrar -->
    @if ($total === 0)
        <p>Todavía no hay ningún objeto registrado. Para probar la aplicación, crea unos cuantos objetos de ejemplo
            inventados con <strong>Faker</strong>.</p>
    @else
        <p class="mensaje mensaje-aviso">Hay {{ $total }} objetos registrados: se borrarán todos y se crearán otros nuevos.</p>
    @endif

    <!-- TODO: con objetos en la tabla y sin conserje identificado, no se puede: aviso en lugar del formulario -->
    <!-- formulario POST a crear-datos.php con la cantidad de objetos -->
    <form method="post" action="crear-datos.php" class="formulario">
        <!-- TODO: token CSRF -->
        <label for="cantidad">¿Cuántos objetos?</label>
        <input type="number" id="cantidad" name="cantidad" min="5" max="100" value="20" required>
        <button>Crear datos de prueba</button>
    </form>
    <p class="nota">Faker usa siempre la misma semilla: con la misma cantidad salen siempre los mismos objetos.</p>
@endsection
