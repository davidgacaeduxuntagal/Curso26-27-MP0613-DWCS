/*
 * 08-jaxon-validar-formulario/public/validar.js
 * Envía el formulario a la función PHP validarFormulario() con la función JavaScript que ha creado Jaxon.
 */
function enviarFormulario() {
    // Se cambia el texto del botón y se desactiva hasta que llegue la respuesta
    // (jaxon.$('id') es un atajo de document.getElementById('id'))
    jaxon.$('enviar').disabled = true;
    jaxon.$('enviar').value = 'Un momento...';

    // Llamada AJAX: jaxon.getFormValues reúne los campos del formulario en un objeto {usu: ..., pass1: ...}.
    // No espera la respuesta: las órdenes de PHP se ejecutarán cuando llegue.
    jaxon_validarFormulario(jaxon.getFormValues('miForm'));

    return false;      // el formulario no se envía de la forma normal
}
