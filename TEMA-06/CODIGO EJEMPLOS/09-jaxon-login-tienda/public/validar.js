/*
 * 09-jaxon-login-tienda/public/validar.js
 * Envía las credenciales a la función PHP vUsuario() y recibe su "respuesta" a través de validado() o noValidado(),
 * a las que llama el servidor con $resp->call(...).
 */
function envForm() {
    const usu = document.getElementById('usu').value;
    const pass = document.getElementById('pass').value;

    // Llamada AJAX a PHP (a ajax.php): no espera la respuesta, vuelve al momento
    jaxon_vUsuario(usu, pass);

    return false;      // anulamos el envío normal del formulario
}

// La llama el servidor si las credenciales son correctas (la sesión ya está iniciada)
function validado() {
    window.location.href = 'listado.php';
}

// La llama el servidor si no lo son
function noValidado() {
    document.getElementById('pass').value = '';
    alert('Usuario o contraseña no válidos.');
}
