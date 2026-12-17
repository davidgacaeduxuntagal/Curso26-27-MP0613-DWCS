<?php
/*
 * views/admin.php: administración de un día. Variables: $titulo, $fecha, $dias, $aviso, $reservas (Reserva[]),
 * $resumen (por pista: pista, reservas, importe) y $total (y $usuario, $csrf, $flash).
 */
?>
<!-- TODO: título con el día, selector de día (que vuelve a admin.php) y aviso si el día no era válido -->
<h2>Administración</h2>
<h3>Resumen por pista</h3>
<table class="lista">
    <thead>
    <tr><th>Pista</th><th>Reservas</th><th>Importe</th></tr>
    </thead>
    <!-- TODO: una fila por pista y, al pie, el total recaudado previsto -->
</table>
<h3>Reservas del día</h3>
<!-- TODO: lista de las reservas (hora, pista, vecino y precio) o "no hay reservas" -->
