@extends('plantillas.base')

@section('titulo', 'Acceso de conserjes')

@section('contenido')
    <!-- despedida al cerrar la sesión, error y formulario de login con el token CSRF -->
    @if ($salida)
        <p class="mensaje mensaje-ok">Has cerrado la sesión. ¡Hasta pronto!</p>
    @endif
    @if ($error !== '')
        <p class="mensaje mensaje-error">{{ $error }}</p>
    @endif
    <form method="post" action="login.php" class="formulario">
        <input type="hidden" name="token" value="{{ $token }}">
        <label for="usuario">Usuario</label>
        <input id="usuario" name="usuario" maxlength="30" value="{{ $usuario }}" autocomplete="username" required>
        <label for="clave">Contraseña</label>
        <input type="password" id="clave" name="clave" autocomplete="current-password" required>
        <button>Entrar</button>
    </form>
    <p class="nota">Cualquiera puede consultar los objetos encontrados; solo los conserjes pueden registrarlos y entregarlos.</p>
@endsection
