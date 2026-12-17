<?php
/*
 * views/cuadrante.php: el cuadrante de un día. Filas = horas, columnas = pistas.
 * Variables: $titulo, $fecha, $dias, $horas, $empezadas, $pistas, $ocupadas, $aviso (y $usuario, $csrf, $flash).
 */
?>
<!-- TODO: título con el día y selector de día -->
<h2>Cuadrante de pistas</h2>
<!-- TODO: aviso si el día pedido no era válido -->
<!-- TODO: sin sesión, explicar que para reservar hay que entrar -->
<!-- TODO: los botones Cancelar de este cuadrante vuelven a él -->
<table class="cuadrante">
    <thead>
    <tr>
        <th>Hora</th>
        <!-- TODO: una columna por pista, con su deporte y su precio por hora -->
    </tr>
    </thead>
    <tbody>
    <!-- TODO: una fila por hora y, en cada celda, cómo está esa pista a esa hora -->
                    <!-- TODO: libre: con sesión, botón Reservar (POST con el token, la pista, el día y la hora) -->
                    <!-- TODO: ocupada por mí: "Tuya" -->
                            <!-- TODO: botón para cancelarla -->
                    <!-- TODO: el administrador ve quién la ha reservado y también puede cancelarla -->
    </tbody>
</table>
