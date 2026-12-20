/*
 * 13-tarea-valoraciones/public/votar.js
 * Votar un producto: solo se envían el producto y los puntos; el usuario lo conoce el servidor por la sesión.
 */
function envVoto(idProducto) {
    const puntos = document.getElementById('spuntos_' + idProducto).value;
    jaxon_miVoto(idProducto, puntos);
}

// La llama el servidor (call) cuando el voto se ha guardado: pedimos las estrellas actualizadas
function votoValido(datos) {
    jaxon_pintarEstrellas(datos.pro);
}
