/*
 * 13-tarea-valoraciones/public/validar.js
 * Login: envía usuario y contraseña a vUsuario() (PHP) y recibe la respuesta en validado() o noValidado().
 */
function envForm() {
    jaxon_vUsuario(document.getElementById('usu').value, document.getElementById('pass').value);
    return false;      // anulamos el envío normal del formulario
}

function validado() {
    window.location.href = 'listado.php';
}

function noValidado() {
    document.getElementById('pass').value = '';
    alert('Usuario o contraseña no válidos.');
}
