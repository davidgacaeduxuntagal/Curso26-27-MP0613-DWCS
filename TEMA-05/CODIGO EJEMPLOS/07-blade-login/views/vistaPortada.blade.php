@extends('plantillas.plantilla1')

@section('titulo', $titulo)

@section('encabezado')
    {{ $encabezado }}
@endsection

@section('contenido')
    <a href="productos.php" class="btn btn-info me-4">Acceder a productos</a>
    <a href="familias.php" class="btn btn-info">Acceder a familias</a>
@endsection
