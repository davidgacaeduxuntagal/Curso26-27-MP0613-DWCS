@extends('plantillas.plantilla1')
@section('titulo', $titulo)
@section('encabezado', $encabezado)
@section('contenido')
    <form action="crearDatos.php" method="post" class="text-center">
        <button class="btn btn-success fs-4"><i class="fa-solid fa-database"></i> Instalar datos de ejemplo</button>
    </form>
@endsection
