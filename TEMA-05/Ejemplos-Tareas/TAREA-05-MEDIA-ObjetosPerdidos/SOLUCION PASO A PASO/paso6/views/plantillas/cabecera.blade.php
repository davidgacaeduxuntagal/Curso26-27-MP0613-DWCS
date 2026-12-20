<header class="cabecera no-imprimir">
    <a class="marca" href="index.php">Objetos perdidos · IES de Rodeira</a>
    <nav>
        <a href="index.php">Listado</a>
        <!-- conserje identificado (registrar objeto, su nombre y cerrar sesión por POST) o Invitado (iniciar sesión) -->
        @if ($conserje)
            <a href="alta.php">Registrar objeto</a>
            <span class="usuario">{{ $conserje['nombre'] }}</span>
            <form method="post" action="logout.php" class="en-linea">
                <input type="hidden" name="token" value="{{ $token }}">
                <button class="boton-enlace">Cerrar sesión</button>
            </form>
        @else
            <span class="usuario">Invitado</span>
            <a href="login.php">Iniciar sesión</a>
        @endif
    </nav>
</header>
