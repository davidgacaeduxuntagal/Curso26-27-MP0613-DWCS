/*
 * 04-validacion-cliente/validar.js
 * Las mismas reglas que validar.php, escritas en JavaScript con jQuery. Se carga al final de la página, cuando
 * los elementos del formulario ya existen.
 *  - $('#usu') selecciona el elemento con id="usu"; .val() devuelve su valor.
 *  - removeClass / addClass quitan o ponen clases CSS: "d-none" oculta el mensaje de error.
 */

// Mismas expresiones regulares que en PHP (en JavaScript se escriben entre barras, sin comillas)
const reNombre = /^[\p{L}\p{N}_]{4,20}$/u;            // la "u" permite \p{L} (cualquier letra) y \p{N}
const reEmail = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;     // sencilla: algo@algo.algo (el servidor usa filter_var)

/** Muestra u oculta el mensaje de error y devuelve si el campo es correcto. */
function marcar(error, correcto) {
    if (correcto) {
        error.addClass('d-none');
    } else {
        error.removeClass('d-none').addClass('text-danger small');
    }
    return correcto;
}

function validarNombre() {
    return marcar($('#errUsu'), reNombre.test($('#usu').val().trim()));
}

function validarPass() {
    const pass1 = $('#pass1').val();
    const pass2 = $('#pass2').val();
    return marcar($('#errPass'), pass1.length > 5 && pass1 === pass2);
}

function validarMail() {
    return marcar($('#errMail'), reEmail.test($('#mail').val().trim()));
}

function validar() {
    // Se llaman las tres ANTES de combinarlas: con validarNombre() && validarMail() && ..., si el nombre
    // fallase no se comprobarían (ni marcarían) los demás campos.
    const nombreOk = validarNombre();
    const passOk = validarPass();
    const mailOk = validarMail();
    return nombreOk && passOk && mailOk;
}

// Capturamos el envío del formulario: si algo no es válido, event.preventDefault() lo cancela
$('#registro').on('submit', function (event) {
    if (!validar()) {
        event.preventDefault();
    }
});
