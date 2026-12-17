<?php
/*
 * 04-formularios-validacion/parciales/formulario.php
 * El formulario de registro. Lo incluye pintarFormulario() (funciones.php), que le pasa $datos, $errores,
 * $mensajeOk y $accion. El mismo código pinta el formulario en la página completa y en la respuesta a htmx.
 *
 *  - action + method: sin JavaScript se envía de la forma de siempre (y el PHP responde con la página completa).
 *  - hx-post + hx-target="this" + hx-swap="outerHTML": con htmx, el PHP devuelve el formulario entero ya
 *    pintado (con los errores junto a cada campo o vacío y con el mensaje de éxito) y sustituye a este.
 *  - novalidate: para ver la validación del servidor (si no, el navegador comprobaría antes required y
 *    type="email" y no dejaría enviar). En una aplicación real se dejan las dos.
 *  - Cada campo se valida también al salir de él: hx-post a validar.php?campo=... con hx-trigger="change".
 *    ¡Ojo con la HERENCIA! Los campos heredarían hx-target="this" y hx-swap="outerHTML" del <form> (y su
 *    respuesta sustituiría al formulario): por eso cada uno pone los suyos. (hx-disinherit="*" en el <form>
 *    también cortaría la herencia.)
 *  - Como validar.php se pide con POST desde un campo que está DENTRO del formulario, htmx envía todos los
 *    campos del formulario (en los GET no lo hace): así validar.php puede comparar pass1 con pass2.
 *  - hx-sync="closest form:abort": si se envía el formulario mientras un campo se está validando, esa
 *    validación se cancela (y si el formulario ya se está enviando, el campo no hace la suya).
 *
 * @var array  $datos      ['usu' => ..., 'mail' => ...]  (las contraseñas nunca se vuelven a escribir)
 * @var array  $errores    ['usu' => mensaje, 'pass' => ..., 'mail' => ...]
 * @var string $mensajeOk
 * @var string $accion     registro.php o registro-200.php
 */
?>
<form id="registro" action="<?= e($accion) ?>" method="post" novalidate
      hx-post="<?= e($accion) ?>" hx-target="this" hx-swap="outerHTML">
    <?php if ($mensajeOk !== ''): ?>
        <p class="ok aparece"><?= e($mensajeOk) ?></p>
    <?php endif; ?>

    <div class="campo<?= isset($errores['usu']) ? ' campo-error' : '' ?>">
        <label for="usu">Usuario</label>
        <input type="text" id="usu" name="usu" value="<?= e($datos['usu']) ?>" required autocomplete="username"
               hx-post="validar.php?campo=usu" hx-trigger="change" hx-target="#errUsu" hx-swap="innerHTML"
               hx-sync="closest form:abort">
        <div id="errUsu" class="error"><?= e($errores['usu'] ?? '') ?></div>
    </div>

    <div class="campo<?= isset($errores['pass']) ? ' campo-error' : '' ?>">
        <label for="pass1">Contraseña</label>
        <input type="password" id="pass1" name="pass1" required autocomplete="new-password">
        <label for="pass2">Repite la contraseña</label>
        <input type="password" id="pass2" name="pass2" required autocomplete="new-password"
               hx-post="validar.php?campo=pass" hx-trigger="change" hx-target="#errPass" hx-swap="innerHTML"
               hx-sync="closest form:abort">
        <div id="errPass" class="error"><?= e($errores['pass'] ?? '') ?></div>
    </div>

    <div class="campo<?= isset($errores['mail']) ? ' campo-error' : '' ?>">
        <label for="mail">Email</label>
        <input type="email" id="mail" name="mail" value="<?= e($datos['mail']) ?>" required autocomplete="email"
               hx-post="validar.php?campo=mail" hx-trigger="change" hx-target="#errMail" hx-swap="innerHTML"
               hx-sync="closest form:abort">
        <div id="errMail" class="error"><?= e($errores['mail'] ?? '') ?></div>
    </div>

    <input type="submit" value="Registrar" name="enviar" id="enviar">
</form>
