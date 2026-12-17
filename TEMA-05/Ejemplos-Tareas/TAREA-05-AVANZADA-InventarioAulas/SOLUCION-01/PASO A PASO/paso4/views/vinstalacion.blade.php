<!-- la vista hereda de la plantilla común y rellena sus secciones -->
@extends('plantillas.plantilla')

@section('titulo', $titulo)

@section('contenido')
    <div class="card card-body">
        <p><i class="fa-solid fa-circle-info text-primary"></i> El inventario está vacío.</p>
        <p>Para probar la aplicación puedes crear unos equipos de ejemplo con datos inventados (Faker).</p>
        <form method="post" action="crearDatos.php">
            <button class="btn btn-primary"><i class="fa-solid fa-wand-magic-sparkles"></i> Crear datos de prueba</button>
        </form>
    </div>
@endsection
