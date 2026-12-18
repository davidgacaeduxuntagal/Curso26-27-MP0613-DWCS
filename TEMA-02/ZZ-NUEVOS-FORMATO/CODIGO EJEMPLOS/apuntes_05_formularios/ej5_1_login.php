<?php
/*
 * ej5_1_login.php — Formulario que se procesa a sí mismo
 *
 * La misma página muestra el formulario y, cuando se envía, procesa los datos. Para saber si se ha enviado
 * se comprueba si existe el botón de envío en $_POST.
 */
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Formularios</title>
</head>
<body style="background: gainsboro">
<h3 style="text-align: center; font-weight: bold">Login</h3>
<?php
/* Aquí procesamos el formulario comprobando si hemos pulsado el botón de envío: si lo hemos hecho,
   procesamos los datos; si no, mostramos el formulario. Fíjate dónde se cierra el else */
if (isset($_POST['enviar'])) {
    // --> procesamos los datos
    $nombre = htmlspecialchars($_POST['nombre'] ?? '');
    $mail   = htmlspecialchars($_POST['mail'] ?? '');
    echo "<p>Tu nombre es: <b>$nombre</b> y tu correo es <b>$mail</b></p>";
} else {
    // --> si no hemos pulsado el botón enviar, pintamos el formulario
?>
<fieldset style="width: 50%; margin: auto">
    <legend>Datos</legend>
    <!-- action con la propia página: PHP_SELF escapado (o action="" sin más) -->
    <form name="form1" action="<?= htmlspecialchars($_SERVER['PHP_SELF']) ?>" method="post">
        <input type="text" name="nombre" placeholder="Nombre" required><br><br>
        <input type="email" name="mail" placeholder="Correo electrónico" required><br><br>
        <input type="submit" value="Enviar" name="enviar">
        <input type="reset" value="Limpiar">
    </form>
</fieldset>
<?php } ?>
</body>
</html>
