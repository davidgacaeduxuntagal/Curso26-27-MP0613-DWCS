<!-- la vista de la portada: hereda de la plantilla y rellena el título y el contenido -->
@extends('plantilla')

@section('titulo', 'Encerrado en el instituto')

@section('contenido')
    <p>Te has quedado encerrado en el IES de Rodeira después de clase. Tienes que encontrar la manera de salir sin
        que salte la alarma... y antes de que el conserje haga la ronda.</p>
    <!-- TODO: el formulario para empezar: el nombre y el botón del evento Empezar -->
@endsection
