/*
 * js/portada.js: el formulario para unirse a una partida (index.php).
 * El navegador comprueba primero los atributos (required, pattern, minlength...); el servidor lo vuelve a comprobar
 * todo, porque el JavaScript y el HTML se pueden cambiar con F12.
 */
// al enviar el formulario no se recarga la página: se llama a JaxonPantallaAlumno.entrar() con sus valores (jaxon.getFormValues)
document.getElementById('fUnirse').addEventListener('submit', (evento) => {
    evento.preventDefault();
    document.getElementById('error').textContent = '';
    JaxonPantallaAlumno.entrar(jaxon.getFormValues('fUnirse'));     // si va bien, el servidor redirige a alumno.php
});
